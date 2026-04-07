<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — SMART RH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-left">
        <div class="auth-brand">SMART<span>RH</span></div>
        <p class="auth-tagline">Crie sua conta para acessar o sistema de controle de jornada.</p>
        <div style="margin-top:32px;font-size:13px;color:#475569;line-height:1.8;">
            <div>✓ Registre seu ponto de onde estiver</div>
            <div>✓ Acompanhe suas horas trabalhadas</div>
            <div>✓ Visualize seu histórico completo</div>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-form">
            <h1 class="auth-heading">Criar conta</h1>
            <p class="auth-sub">Preencha os dados para se cadastrar</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group" style="margin-bottom:14px;">
                    <label for="name">Nome completo</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Seu nome" required autofocus>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="margin-bottom:24px;">
                    <label for="password_confirmation">Confirmar senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repita a senha" required>
                </div>
                <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:11px;">
                    Criar conta
                </button>
            </form>

            <p class="auth-link">
                Já tem conta? <a href="{{ route('login') }}">Entrar</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
