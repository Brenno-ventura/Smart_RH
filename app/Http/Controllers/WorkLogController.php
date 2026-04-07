<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\WorkLog;
use App\Services\WorkLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\Csv\Writer;

class WorkLogController extends Controller
{
    public function __construct(private WorkLogService $service) {}

    // ── Funcionário: registrar ponto via AJAX ─────────────────────────────────

    public function clock(Request $request)
    {
        $employee = Auth::user()->employee;

        if (! $employee) {
            return response()->json(['error' => 'Perfil de funcionário não encontrado.'], 422);
        }

        try {
            $log = $this->service->clock($employee);
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success'          => true,
            'message'          => 'Ponto registrado com sucesso!',
            'status_label'     => $log->statusLabel(),
            'status_color'     => $log->statusColor(),
            'next_action'      => $log->nextAction(),
            'next_action_label'=> $log->nextActionLabel(),
            'is_complete'      => $log->isComplete(),
            'worked_human'     => $log->workedHuman(),
            'clock_in'         => $log->clock_in?->format('H:i'),
            'lunch_out'        => $log->lunch_out?->format('H:i'),
            'lunch_in'         => $log->lunch_in?->format('H:i'),
            'clock_out'        => $log->clock_out?->format('H:i'),
        ]);
    }

    // ── Funcionário: histórico próprio ────────────────────────────────────────

    public function history(Request $request)
    {
        $employee = Auth::user()->employee;

        if (! $employee) {
            return redirect()->route('dashboard');
        }

        $logs = $employee->workLogs()
            ->orderByDesc('date')
            ->paginate(20);

        return view('work-logs.history', compact('logs', 'employee'));
    }

    // ── Gestor: lista todos os registros ──────────────────────────────────────

    public function index(Request $request)
    {
        $query = WorkLog::with('employee.user')
            ->when($request->employee_id, fn($q, $id) => $q->where('employee_id', $id))
            ->when($request->date_from,   fn($q, $d)  => $q->whereDate('date', '>=', $d))
            ->when($request->date_to,     fn($q, $d)  => $q->whereDate('date', '<=', $d))
            ->when($request->status, function ($q, $s) {
                match ($s) {
                    'complete'   => $q->whereNotNull('clock_out'),
                    'incomplete' => $q->whereNull('clock_out'),
                    default      => null,
                };
            })
            ->orderByDesc('date')
            ->orderByDesc('id');

        $logs      = $query->paginate(20)->withQueryString();
        $employees = Employee::with('user')->orderBy('id')->get();

        return view('work-logs.index', compact('logs', 'employees'));
    }

    // ── Gestor: editar registro ───────────────────────────────────────────────

    public function update(Request $request, WorkLog $workLog)
    {
        $data = $request->validate([
            'clock_in'  => ['nullable', 'date_format:H:i'],
            'lunch_out' => ['nullable', 'date_format:H:i'],
            'lunch_in'  => ['nullable', 'date_format:H:i'],
            'clock_out' => ['nullable', 'date_format:H:i'],
        ]);

        $date = $workLog->date->format('Y-m-d');

        foreach (['clock_in', 'lunch_out', 'lunch_in', 'clock_out'] as $field) {
            $workLog->$field = isset($data[$field]) && $data[$field]
                ? "{$date} {$data[$field]}:00"
                : null;
        }

        $this->service->recalculate($workLog);

        return back()->with('success', 'Registro atualizado!');
    }

    // ── Exportações ───────────────────────────────────────────────────────────

    public function exportCsv(Request $request)
    {
        $logs = WorkLog::with('employee.user')
            ->when($request->date_from, fn($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($request->date_to,   fn($q, $d) => $q->whereDate('date', '<=', $d))
            ->orderByDesc('date')
            ->get();

        $csv = Writer::createFromString();
        $csv->insertOne(['Funcionário', 'Data', 'Entrada', 'Saída Almoço', 'Retorno Almoço', 'Saída Final', 'Trabalhado', 'Horas Extras']);

        foreach ($logs as $log) {
            $csv->insertOne([
                $log->employee->user->name,
                $log->date->format('d/m/Y'),
                $log->clock_in?->format('H:i')  ?? '—',
                $log->lunch_out?->format('H:i') ?? '—',
                $log->lunch_in?->format('H:i')  ?? '—',
                $log->clock_out?->format('H:i') ?? '—',
                $log->workedHuman(),
                $log->overtimeHuman(),
            ]);
        }

        return response((string) $csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="registros-ponto-'.now()->format('Y-m-d').'.csv"');
    }

    public function exportPdf(Request $request)
    {
        $logs = WorkLog::with('employee.user')
            ->when($request->date_from, fn($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($request->date_to,   fn($q, $d) => $q->whereDate('date', '<=', $d))
            ->orderByDesc('date')
            ->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('work-logs.pdf', compact('logs'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('registros-ponto-'.now()->format('Y-m-d').'.pdf');
    }
}
