@extends('layouts.app')

@section('title', 'Meu Dashboard')
@section('page-title', 'Olá, ' . auth()->user()->name)
@section('page-subtitle', now()->format('l, d \d\e F \d\e Y'))

@section('content')

@php
    $steps = [
        ['field' => 'clock_in',  'label' => "Entrada"],
        ['field' => 'lunch_out', 'label' => "Saída almoço"],
        ['field' => 'lunch_in',  'label' => "Retorno"],
        ['field' => 'clock_out', 'label' => "Saída final"],
    ];
    $nextAction = $todayLog?->nextAction();
@endphp

<div class="grid-2" style="gap:24px;margin-bottom:24px;">

    {{-- Clock Widget --}}
    <div class="clock-widget">
        <div class="current-time" id="live-clock">--:--:--</div>
        <div class="current-date">{{ now()->format('d/m/Y') }}</div>

        {{-- Timeline dos 4 passos --}}
        <div class="timeline">
            @foreach($steps as $i => $step)
            @php
                $value = $todayLog?->{$step['field']};
                $isDone = $value !== null;
                $isCurrent = !$isDone && ($nextAction === $step['field']);
                $cls = $isDone ? 'done' : ($isCurrent ? 'current' : '');
            @endphp
            <div class="timeline-step {{ $cls }}" id="step-{{ $i }}">
                <div class="step-dot" id="step-dot-{{ $i }}">{{ $isDone ? '✓' : ($i + 1) }}</div>
                <div class="step-label">{{ $step['label'] }}</div>
                <div class="step-time" id="step-time-{{ $i }}">
                    {{ $value ? $value->format('H:i') : '' }}
                </div>
            </div>
            @endforeach
        </div>

        {{-- Botão de ponto --}}
        @if($todayLog?->isComplete())
            <button class="btn next-btn" disabled>Jornada concluída ✓</button>
        @else
            @php $label = $todayLog ? $todayLog->nextActionLabel() : 'Registrar entrada'; @endphp
            <button id="clock-btn" data-label="{{ $label }}" class="btn next-btn">
                {{ $label }}
            </button>
        @endif
    </div>

    {{-- Status do dia --}}
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-medium">Status hoje</span>
                    <span id="status-badge" class="badge badge-{{ $todayLog?->statusColor() ?? 'gray' }}">
                        {{ $todayLog?->statusLabel() ?? 'Sem registro' }}
                    </span>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                        <div class="text-xs text-muted">Trabalhado hoje</div>
                        <div class="font-semibold" style="font-size:20px;margin-top:4px;" id="worked-today">
                            {{ $todayLog?->workedHuman() ?? '—' }}
                        </div>
                    </div>
                    <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                        <div class="text-xs text-muted">Horas extras hoje</div>
                        <div class="font-semibold {{ ($todayLog?->overtime_minutes ?? 0) >= 0 ? 'text-success' : 'text-danger' }}" style="font-size:20px;margin-top:4px;">
                            {{ $todayLog?->isComplete() ? $todayLog->overtimeHuman() : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="text-xs text-muted" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em;">{{ now()->format('F Y') }}</div>
                <div class="grid-2" style="gap:12px;">
                    @php
                        $wh = intdiv($workedThisMonth, 60);
                        $wm = $workedThisMonth % 60;
                        $oh = intdiv(abs($overtimeThisMonth), 60);
                        $om = abs($overtimeThisMonth) % 60;
                    @endphp
                    <div>
                        <div class="text-xs text-muted">Horas no mês</div>
                        <div class="font-semibold" style="font-size:18px;margin-top:4px;">{{ $wh }}h {{ str_pad($wm, 2, '0', STR_PAD_LEFT) }}m</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Extras no mês</div>
                        <div class="font-semibold {{ $overtimeThisMonth >= 0 ? 'text-success' : 'text-danger' }}" style="font-size:18px;margin-top:4px;">
                            {{ $overtimeThisMonth >= 0 ? '+' : '-' }}{{ $oh }}h{{ str_pad($om, 2, '0', STR_PAD_LEFT) }}m
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Histórico recente --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Histórico recente</span>
        <a href="{{ route('work-log.history') }}" class="btn btn-ghost btn-sm">Ver tudo</a>
    </div>
    @if($recentLogs->isEmpty())
        <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">
            Nenhum registro encontrado ainda.
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Entrada</th>
                        <th>Saída almoço</th>
                        <th>Retorno</th>
                        <th>Saída</th>
                        <th>Trabalhado</th>
                        <th>Extras</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                    <tr>
                        <td class="font-medium">{{ $log->date->format('d/m/Y') }}</td>
                        <td class="text-mono">{{ $log->clock_in?->format('H:i')  ?? '—' }}</td>
                        <td class="text-mono">{{ $log->lunch_out?->format('H:i') ?? '—' }}</td>
                        <td class="text-mono">{{ $log->lunch_in?->format('H:i')  ?? '—' }}</td>
                        <td class="text-mono">{{ $log->clock_out?->format('H:i') ?? '—' }}</td>
                        <td class="text-mono font-medium">{{ $log->workedHuman() }}</td>
                        <td class="text-mono {{ $log->overtime_minutes >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $log->isComplete() ? $log->overtimeHuman() : '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Gráfico de Horas --}}
<div class="card" style="margin-top: 24px;">
    <div class="card-header">
        <span class="card-title">Minha Produtividade Recente (Horas Trabalhadas)</span>
    </div>
    <div class="card-body">
        <canvas id="employeeChart" width="400" height="120"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('employeeChart').getContext('2d');
        const logs = @json($recentLogs->reverse()->values());

        const labels = logs.map(l => {
            const date = new Date(l.date);
            return date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
        });

        const dataHours = logs.map(l => l.worked_minutes ? (l.worked_minutes / 60).toFixed(1) : 0);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: dataHours,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Horas' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    });
</script>
@endpush

@endsection
