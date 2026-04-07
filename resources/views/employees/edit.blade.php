@extends('layouts.app')

@section('title', 'Editar Funcionário')
@section('page-title', 'Editar Funcionário')
@section('page-subtitle', $employee->user->name)

@section('content')
<div style="max-width:720px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Dados do funcionário</span>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-ghost btn-sm">Voltar</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('employees.update', $employee) }}">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome completo *</label>
                        <input type="text" name="name" value="{{ old('name', $employee->user->name) }}" required>
                        @error('name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" name="email" value="{{ old('email', $employee->user->email) }}" required>
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>CPF *</label>
                        <input type="text" name="cpf" value="{{ old('cpf', $employee->cpf) }}" maxlength="14" required>
                        @error('cpf')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Cargo *</label>
                        <input type="text" name="position" value="{{ old('position', $employee->position) }}" required>
                        @error('position')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Data de admissão *</label>
                        <input type="date" name="hired_at" value="{{ old('hired_at', $employee->hired_at->format('Y-m-d')) }}" required>
                        @error('hired_at')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group full">
                        <label>Endereço *</label>
                        <input type="text" name="address" value="{{ old('address', $employee->address) }}" required>
                        @error('address')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-ghost">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
