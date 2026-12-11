@extends('layouts.app')

@section('title', 'Entrar')
@section('content')
<section class="auth-wrap">
    <form class="auth-card" action="{{ route('login.store') }}" method="POST">
        @csrf
        <span class="eyebrow">BOM TER VOCÊ DE VOLTA</span><h1>Entrar na DUNO</h1><p>Acesse sua conta para acompanhar sua jornada.</p>
        <label>E-mail<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
        @error('email')<p class="field-error">{{ $message }}</p>@enderror
        <label>Senha<input type="password" name="password" autocomplete="current-password" required></label>
        @error('password')<p class="field-error">{{ $message }}</p>@enderror
        <label class="check-label"><input type="checkbox" name="remember" value="1"> Manter conectado</label>
        <button class="button button-primary button-full" type="submit">Entrar</button>
        <p class="auth-foot">Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </form>
</section>
@endsection
