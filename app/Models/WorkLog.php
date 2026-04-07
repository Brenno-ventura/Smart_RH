<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'clock_in',
        'lunch_out',
        'lunch_in',
        'clock_out',
        'worked_minutes',
        'overtime_minutes',
    ];

    protected $casts = [
        'date'      => 'date',
        'clock_in'  => 'datetime',
        'lunch_out' => 'datetime',
        'lunch_in'  => 'datetime',
        'clock_out' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // ── Status helpers ────────────────────────────────────────────────────────

    /**
     * Retorna o próximo campo a ser preenchido.
     * null = jornada completa.
     */
    public function nextAction(): ?string
    {
        if (! $this->clock_in)  return 'clock_in';
        if (! $this->lunch_out) return 'lunch_out';
        if (! $this->lunch_in)  return 'lunch_in';
        if (! $this->clock_out) return 'clock_out';
        return null;
    }

    public function isComplete(): bool
    {
        return $this->nextAction() === null;
    }

    public function statusLabel(): string
    {
        return match ($this->nextAction()) {
            'clock_in'  => 'Aguardando entrada',
            'lunch_out' => 'Em andamento',
            'lunch_in'  => 'Em almoço',
            'clock_out' => 'Retornou do almoço',
            null        => 'Concluído',
        };
    }

    public function statusColor(): string
    {
        return match ($this->nextAction()) {
            'clock_in'  => 'gray',
            'lunch_out' => 'blue',
            'lunch_in'  => 'yellow',
            'clock_out' => 'orange',
            null        => 'green',
        };
    }

    public function nextActionLabel(): string
    {
        return match ($this->nextAction()) {
            'clock_in'  => 'Registrar entrada',
            'lunch_out' => 'Saída para almoço',
            'lunch_in'  => 'Retorno do almoço',
            'clock_out' => 'Saída final',
            null        => '',
        };
    }

    // ── Time helpers ──────────────────────────────────────────────────────────

    public function workedHuman(): string
    {
        if ($this->worked_minutes === 0) return '—';
        $h = intdiv($this->worked_minutes, 60);
        $m = $this->worked_minutes % 60;
        return sprintf('%dh %02dm', $h, $m);
    }

    public function overtimeHuman(): string
    {
        $abs = abs($this->overtime_minutes);
        $h   = intdiv($abs, 60);
        $m   = $abs % 60;
        $str = sprintf('%dh %02dm', $h, $m);
        return $this->overtime_minutes >= 0 ? "+{$str}" : "-{$str}";
    }
}
