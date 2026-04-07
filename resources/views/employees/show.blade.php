@extends('layouts.app')

@section('title', $employee->user->name)
@section('page-title', $employee->user->name)
@section('page-subtitle', $employee->position . ' · desde ' . $employee->hired_at->format('d/m/Y'))

@section('topbar-actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-ghost btn-sm">Editar</a>
    <a href="{{ route('employees.index') }}" class="btn btn-ghost btn-sm">← Voltar</a>
@endsection

@section('content')

@php
    $wh = intdiv($workedThisMonth, 60); $wm = $workedThisMonth % 60;
    $oh = intdiv(abs($overtimeThisMonth), 60); $om = abs($overtimeThisMonth) % 60;
@endphp

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-body">
            <div class="text-xs text-muted" style="margin-bottom:12px;text-transform:uppercase;letter-spacing:.05em;">Informações</div>
            <table style="font-size:14px;width:100%;">
                <tr><td style="color:var(--slate-400);padding:6px 0;width:40%;">E-mail</td><td>{{ $employee->user->email }}</td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">CPF</td><td class="text-mono">{{ $employee->cpf }}</td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">Endereço</td><td>{{ $employee->address }}</td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">Admissão</td><td>{{ $employee->hired_at->format('d/m/Y') }}</td></tr>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-xs text-muted" style="margin-bottom:12px;text-transform:uppercase;letter-spacing:.05em;">{{ now()->format('F Y') }}</div>
            <div class="grid-2" style="gap:12px;">
                <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                    <div class="text-xs text-muted">Horas trabalhadas</div>
                    <div class="font-semibold" style="font-size:20px;margin-top:4px;">{{ $wh }}h {{ str_pad($wm, 2, '0', STR_PAD_LEFT) }}m</div>
                </div>
                <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                    <div class="text-xs text-muted">Horas extras</div>
                    <div class="font-semibold {{ $overtimeThisMonth >= 0 ? 'text-success' : 'text-danger' }}" style="font-size:20px;margin-top:4px;">
                        {{ $overtimeThisMonth >= 0 ? '+' : '-' }}{{ $oh }}h{{ str_pad($om, 2, '0', STR_PAD_LEFT) }}m
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Histórico de registros</span>
    </div>
    @if($recentLogs->isEmpty())
        <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum registro encontrado.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th><th>Entrada</th><th>Saída almoço</th><th>Retorno</th><th>Saída</th><th>Trabalhado</th><th>Extras</th><th>Status</th>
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
                        <td><span class="badge badge-{{ $log->statusColor() }}">{{ $log->statusLabel() }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
