<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SMART RH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="auth-page">
    <div class="auth-left">
        <div class="auth-brand">SMART<span>RH</span></div>
        <p class="auth-tagline">Gestão de pessoas e controle de jornada de trabalho para equipes modernas.</p>

        <div style="margin-top:48px;border-top:1px solid rgba(255,255,255,.08);padding-top:28px;">
            <div style="font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px;">Acesso rápido (demo)</div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:14px 16px;margin-bottom:8px;">
                <div style="font-size:12px;color:#6366f1;font-weight:600;margin-bottom:4px;">GESTOR DE RH</div>
                <div style="font-size:13px;color:#94a3b8;">gestor@smartrh.com</div>
                <div style="font-size:13px;color:#94a3b8;">senha: password</div>
            </div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:14px 16px;">
                <div style="font-size:12px;color:#10b981;font-weight:600;margin-bottom:4px;">FUNCIONÁRIO</div>
                <div style="font-size:13px;color:#94a3b8;">ana@smartrh.com</div>
                <div style="font-size:13px;color:#94a3b8;">senha: password</div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form">
            <h1 class="auth-heading">Bem-vindo de volta</h1>
            <p class="auth-sub">Entre na sua conta para continuar</p>

            <?php if($errors->any()): ?>
                <div class="alert alert-error" style="margin-bottom:16px;margin-left:0;margin-right:0;">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group" style="margin-bottom:16px;">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="seu@email.com" required autofocus>
                </div>
                <div class="form-group" style="margin-bottom:24px;">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:11px;">
                    Entrar
                </button>
            </form>

            <p class="auth-link">
                Não tem conta? <a href="<?php echo e(route('register')); ?>">Cadastre-se</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\smart-rh\resources\views/auth/login.blade.php ENDPATH**/ ?>