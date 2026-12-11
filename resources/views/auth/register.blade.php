@extends('layouts.app')

@section('title', 'Criar conta')
@section('content')
<section class="auth-wrap">
    <form class="auth-card" action="{{ route('register.store') }}" method="POST">
        @csrf
        <span class="eyebrow">SEU PRÓXIMO PASSO</span><h1>Criar conta</h1><p>Faça parte da comunidade DUNO.</p>
        <label>Nome<input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
        <label>E-mail<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190"></label>
        @error('email')<p class="field-error">{{ $message }}</p>@enderror
        <label>Senha<input type="password" name="password" autocomplete="new-password" required minlength="10"></label>
        @error('password')<p class="field-error">{{ $message }}</p>@enderror
        <label>Confirme a senha<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="10"></label>
        <button class="button button-primary button-full" type="submit">Criar minha conta</button>
        <p class="auth-foot">Já tem cadastro? <a href="{{ route('login') }}">Entrar</a></p>
    </form>
</section>
@endsection
