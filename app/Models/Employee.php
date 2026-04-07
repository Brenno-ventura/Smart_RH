<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'cpf',
        'position',
        'address',
        'hired_at',
    ];

    protected $casts = [
        'hired_at' => 'date',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /** Retorna o work_log de hoje ou null */
    public function todayLog(): ?WorkLog
    {
        return $this->workLogs()
            ->whereDate('date', today())
            ->first();
    }

    /** Total de minutos extras no mês corrente */
    public function overtimeMinutesThisMonth(): int
    {
        return (int) $this->workLogs()
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('overtime_minutes');
    }

    /** Total de minutos trabalhados no mês corrente */
    public function workedMinutesThisMonth(): int
    {
        return (int) $this->workLogs()
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('worked_minutes');
    }
}
