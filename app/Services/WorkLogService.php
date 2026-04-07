<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\WorkLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class WorkLogService
{
    /**
     * Registra o próximo ponto do funcionário.
     * Toda a lógica de negócio fica aqui, fora do controller.
     *
     * @throws \RuntimeException quando a ação não é válida
     */
    public function clock(Employee $employee): WorkLog
    {
        return DB::transaction(function () use ($employee) {
            $log = WorkLog::firstOrCreate(
                ['employee_id' => $employee->id, 'date' => today()],
            );

            $action = $log->nextAction();

            if ($action === null) {
                throw new \RuntimeException('Jornada do dia já foi concluída.');
            }

            $log->$action = now();

            // Calcula horas ao completar a jornada
            if ($action === 'clock_out') {
                $this->calculateMinutes($log);
            }

            $log->save();

            return $log;
        });
    }

    /**
     * Cálculo:
     *   worked = (clock_out - clock_in) - (lunch_in - lunch_out)
     *   overtime = worked - 480 min (8h padrão)
     */
    private function calculateMinutes(WorkLog $log): void
    {
        $totalMinutes = Carbon::parse($log->clock_in)
            ->diffInMinutes(Carbon::parse($log->clock_out));

        $lunchMinutes = Carbon::parse($log->lunch_out)
            ->diffInMinutes(Carbon::parse($log->lunch_in));

        $worked = $totalMinutes - $lunchMinutes;

        $log->worked_minutes   = max(0, $worked);
        $log->overtime_minutes = $worked - 480; // 8h = 480min
    }

    /**
     * Recalcula e salva os minutos (usado pelo gestor ao editar).
     */
    public function recalculate(WorkLog $log): void
    {
        if ($log->clock_in && $log->clock_out && $log->lunch_out && $log->lunch_in) {
            $this->calculateMinutes($log);
            $log->save();
        }
    }
}
