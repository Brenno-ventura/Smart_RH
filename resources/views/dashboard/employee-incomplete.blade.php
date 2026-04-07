@extends('layouts.app')
@section('title', 'Perfil Incompleto')
@section('page-title', 'Bem-vindo!')
@section('content')
<div class="card" style="max-width:480px;margin:40px auto;text-align:center;padding:40px;">
    <div style="font-size:48px;margin-bottom:16px;">👋</div>
    <h2 style="font-size:18px;font-weight:600;margin-bottom:8px;">Seu perfil ainda está sendo configurado</h2>
    <p style="color:var(--slate-500);font-size:14px;line-height:1.6;">
        Aguarde o Gestor de RH completar o seu cadastro com CPF, cargo e demais informações. Depois disso você poderá registrar sua jornada normalmente.
    </p>
</div>
@endsection
