@extends('layouts.app')

@section('title', 'Funcionários')
@section('page-title', 'Funcionários')
@section('page-subtitle', 'Gerencie os colaboradores da empresa')

@section('topbar-actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
        Novo funcionário
    </a>
@endsection

@section('content')

{{-- Filtro --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" class="flex gap-3 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nome ou cargo…" style="max-width:300px;">
            <button type="submit" class="btn btn-ghost btn-sm">Buscar</button>
            @if(request('search'))
                <a href="{{ route('employees.index') }}" class="btn btn-ghost btn-sm">Limpar</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>CPF</th>
                    <th>Cargo</th>
                    <th>Admissão</th>
                    <th>Ponto hoje</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                @php $todayLog = $employee->todayLog(); @endphp
                <tr>
                    <td class="font-medium">{{ $employee->user->name }}</td>
                    <td class="text-sm text-muted">{{ $employee->user->email }}</td>
                    <td class="text-mono text-sm">{{ $employee->cpf }}</td>
                    <td>{{ $employee->position }}</td>
                    <td class="text-sm">{{ $employee->hired_at->format('d/m/Y') }}</td>
                    <td>
                        @if($todayLog)
                            <span class="badge badge-{{ $todayLog->statusColor() }}">{{ $todayLog->statusLabel() }}</span>
                        @else
                            <span class="badge badge-gray">Sem registro</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="flex gap-2" style="justify-content:flex-end;">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-ghost btn-sm">Ver</a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-ghost btn-sm">Editar</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Remover {{ $employee->user->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Remover</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum funcionário encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--slate-100);">
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
