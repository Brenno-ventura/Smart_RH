<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; font-weight: bold; margin-bottom: 4px; }
        p.sub { font-size: 11px; color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead th { background: #1e293b; color: #fff; padding: 7px 10px; text-align: left; font-weight: 600; }
        tbody td { padding: 6px 10px; border-bottom: 1px solid #e2e8f0; }
        tbody tr:nth-child(even) td { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 9px; font-weight: 600; }
        .green  { background: #d1fae5; color: #047857; }
        .blue   { background: #dbeafe; color: #1d4ed8; }
        .yellow { background: #fef3c7; color: #92400e; }
        .orange { background: #ffedd5; color: #c2410c; }
        .gray   { background: #f1f5f9; color: #475569; }
    </style>
</head>
<body>
    <h1>SMART RH — Registros de Ponto</h1>
    <p class="sub">Gerado em {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Funcionário</th>
                <th>Data</th>
                <th>Entrada</th>
                <th>Saída almoço</th>
                <th>Retorno</th>
                <th>Saída final</th>
                <th>Trabalhado</th>
                <th>Extras</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->employee->user->name }}</td>
                <td>{{ $log->date->format('d/m/Y') }}</td>
                <td>{{ $log->clock_in?->format('H:i')  ?? '—' }}</td>
                <td>{{ $log->lunch_out?->format('H:i') ?? '—' }}</td>
                <td>{{ $log->lunch_in?->format('H:i')  ?? '—' }}</td>
                <td>{{ $log->clock_out?->format('H:i') ?? '—' }}</td>
                <td>{{ $log->workedHuman() }}</td>
                <td>{{ $log->isComplete() ? $log->overtimeHuman() : '—' }}</td>
                <td><span class="badge {{ $log->statusColor() }}">{{ $log->statusLabel() }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
