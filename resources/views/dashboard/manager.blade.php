@extends('layouts.app')

@section('title', 'Dashboard Gestor')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Visão geral da equipe — ' . now()->format('d \d\e F \d\e Y'))

@section('topbar-actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
        Novo funcionário
    </a>
@endsection

@section('content')

{{-- Metrics --}}
<div class="metrics-grid">
    <div class="metric-card indigo">
        <div class="metric-label">Total de funcionários</div>
        <div class="metric-value">{{ $totalEmployees }}</div>
        <div class="metric-sub">cadastrados no sistema</div>
    </div>
    <div class="metric-card emerald">
        <div class="metric-label">Presentes hoje</div>
        <div class="metric-value">{{ $presentCount }}</div>
        <div class="metric-sub">com ponto registrado</div>
    </div>
    <div class="metric-card amber">
        <div class="metric-label">Horas extras hoje</div>
        <div class="metric-value">
            @php $h = intdiv(abs($overtimeMinutesToday), 60); $m = abs($overtimeMinutesToday) % 60; @endphp
            {{ $h }}h {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}m
        </div>
        <div class="metric-sub">jornadas concluídas</div>
    </div>
    <div class="metric-card red">
        <div class="metric-label">Sem registro</div>
        <div class="metric-value">{{ $totalEmployees - $presentCount }}</div>
        <div class="metric-sub">funcionários hoje</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 24px;">
    {{-- Gráfico: Presença da Equipe --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Presença da Equipe (Hoje)</span>
        </div>
        <div class="card-body" style="display: flex; justify-content: center; height: 260px;">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

    {{-- Gráfico: Produtividade do Mês --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Top 5 Funcionários (Horas no Mês)</span>
        </div>
        <div class="card-body" style="height: 260px;">
            <canvas id="topEmployeesChart"></canvas>
        </div>
    </div>
</div>

<div class="grid-2">

    {{-- Registros de hoje --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Registros de hoje</span>
            <a href="{{ route('work-logs.index') }}" class="btn btn-ghost btn-sm">Ver todos</a>
        </div>
        @if($todayLogs->isEmpty())
            <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">
                Nenhum registro hoje ainda.
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Entrada</th>
                            <th>Trabalhado</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todayLogs as $log)
                        <tr>
                            <td class="font-medium">{{ $log->employee->user->name }}</td>
                            <td class="text-mono">{{ $log->clock_in?->format('H:i') ?? '—' }}</td>
                            <td class="text-mono">{{ $log->workedHuman() }}</td>
                            <td><span class="badge badge-{{ $log->statusColor() }}">{{ $log->statusLabel() }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Top funcionários no mês --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Horas no mês — {{ now()->format('F') }}</span>
        </div>
        @if($topEmployees->isEmpty())
            <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum dado disponível.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Cargo</th>
                            <th>Trabalhado</th>
                            <th>Extras</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topEmployees as $row)
                        @php
                            $wh = intdiv($row['worked_minutes'], 60);
                            $wm = $row['worked_minutes'] % 60;
                            $ot = $row['overtime'];
                            $oh = intdiv(abs($ot), 60);
                            $om = abs($ot) % 60;
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $row['employee']) }}" style="color:var(--indigo-600);text-decoration:none;font-weight:500;">
                                    {{ $row['employee']->user->name }}
                                </a>
                            </td>
                            <td class="text-sm text-muted">{{ $row['employee']->position }}</td>
                            <td class="text-mono">{{ $wh }}h {{ str_pad($wm, 2, '0', STR_PAD_LEFT) }}m</td>
                            <td class="text-mono {{ $ot >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $ot >= 0 ? '+' : '-' }}{{ $oh }}h{{ str_pad($om, 2, '0', STR_PAD_LEFT) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dados globais de cores Chart.js para Dark Mode
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';

        // 1. Gráfico de Presença (Doughnut)
        const total = {{ $totalEmployees }};
        const present = {{ $presentCount }};
        const absent = total - present;

        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Presentes', 'Ausentes'],
                datasets: [{
                    data: [present, absent],
                    backgroundColor: ['#10b981', '#f87171'],
                    borderColor: ['#059669', '#ef4444'],
                    borderWidth: 1,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // 2. Gráfico do Top 5 Funcionários (Bar)
        const topEmployees = @json($topEmployees);
        const topLabels = topEmployees.map(item => item.employee.user.name);
        // Converter minutos para horas completas
        const topHours = topEmployees.map(item => item.worked_minutes ? (item.worked_minutes / 60).toFixed(1) : 0);

        const topCtx = document.getElementById('topEmployeesChart').getContext('2d');
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: topLabels,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: topHours,
                    backgroundColor: 'rgba(99, 102, 241, 0.7)',
                    borderColor: '#4f46e5',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
@endpush

@endsection
