<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('role', 'employee');

        if ($user->isManager()) {
            return $this->managerDashboard();
        }

        return $this->employeeDashboard($user);
    }

    // ── Gestor ────────────────────────────────────────────────────────────────

    private function managerDashboard()
    {
        $totalEmployees = Employee::count();

        $todayLogs = WorkLog::with('employee.user')
            ->whereDate('date', today())
            ->latest()
            ->get();

        // Funcionários sem registro hoje
        $presentCount = $todayLogs->count();

        // Horas extras totais hoje (apenas jornadas concluídas)
        $overtimeMinutesToday = $todayLogs
            ->where('clock_out', '!=', null)
            ->sum('overtime_minutes');

        // Top 5 funcionários com mais horas no mês
        $topEmployees = Employee::with('user')
            ->get()
            ->map(fn($e) => [
                'employee'       => $e,
                'worked_minutes' => $e->workedMinutesThisMonth(),
                'overtime'       => $e->overtimeMinutesThisMonth(),
            ])
            ->sortByDesc('worked_minutes')
            ->take(5)
            ->values();

        return view('dashboard.manager', compact(
            'totalEmployees',
            'todayLogs',
            'presentCount',
            'overtimeMinutesToday',
            'topEmployees',
        ));
    }

    // ── Funcionário ───────────────────────────────────────────────────────────

    private function employeeDashboard($user)
    {
        $employee = $user->employee;

        // Funcionário pode não ter perfil completo ainda
        if (! $employee) {
            return view('dashboard.employee-incomplete');
        }

        $todayLog = $employee->todayLog();

        $recentLogs = $employee->workLogs()
            ->orderByDesc('date')
            ->take(10)
            ->get();

        $workedThisMonth   = $employee->workedMinutesThisMonth();
        $overtimeThisMonth = $employee->overtimeMinutesThisMonth();

        return view('dashboard.employee', compact(
            'employee',
            'todayLog',
            'recentLogs',
            'workedThisMonth',
            'overtimeThisMonth',
        ));
    }
}
