@extends('layouts.app')

@section('title', 'Novo Funcionário')
@section('page-title', 'Novo Funcionário')
@section('page-subtitle', 'Preencha os dados para cadastrar um colaborador')

@section('content')
<div style="max-width:720px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Dados do funcionário</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('employees.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome completo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        @error('name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Senha *</label>
                        <input type="password" name="password" placeholder="Mínimo 8 caracteres" required>
                        @error('password')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Confirmar senha *</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                    <div class="form-group">
                        <label>CPF *</label>
                        <input type="text" name="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00" maxlength="14" required>
                        @error('cpf')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Cargo *</label>
                        <input type="text" name="position" value="{{ old('position') }}" placeholder="Ex: Desenvolvedor" required>
                        @error('position')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Data de admissão *</label>
                        <input type="date" name="hired_at" value="{{ old('hired_at') }}" required>
                        @error('hired_at')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group full">
                        <label>Endereço *</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Rua, número, cidade — estado" required>
                        @error('address')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit" class="btn btn-primary">Cadastrar funcionário</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-ghost">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
