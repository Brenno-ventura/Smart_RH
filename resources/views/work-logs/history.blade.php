@extends('layouts.app')

@section('title', 'Meu Histórico')
@section('page-title', 'Meu Histórico')
@section('page-subtitle', 'Todos os seus registros de ponto')

@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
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
                @forelse($logs as $log)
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
                @empty
                <tr><td colspan="8" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum registro encontrado ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--slate-100);">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
