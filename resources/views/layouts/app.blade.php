<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DUNO Calçados') · DUNO</title>
    <meta name="description" content="@yield('description', 'Encontre seu próximo passo na DUNO Calçados.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <div class="top-strip">SEU PRÓXIMO PASSO COMEÇA AQUI <span>·</span> ENVIO PARA TODO O BRASIL</div>
    <header class="site-header" x-data="{ menuOpen: false, scrolled: false }" @scroll.window.passive="scrolled = window.scrollY > 8" :class="{ 'is-scrolled': scrolled }">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="DUNO Calçados - início"><x-duno-logo /></a>
            <button class="menu-toggle" type="button" @click="menuOpen = !menuOpen" :aria-label="menuOpen ? 'Fechar menu' : 'Abrir menu'" :aria-expanded="menuOpen.toString()"><x-icon name="menu" size="24" /></button>
            <nav class="main-nav" :class="{ 'is-open': menuOpen }">
                <a href="{{ route('vitrine') }}">Calçados</a>
                <a href="{{ route('vitrine', ['ordem' => 'mais_vendidos']) }}">Mais vendidos</a>
                <a href="{{ route('home') }}#categorias">Categorias</a>
            </nav>
            <div class="header-actions">
                <a class="header-link" href="{{ route('vitrine') }}" aria-label="Buscar produtos"><x-icon name="search" /><span class="action-label">Buscar</span></a>
                @auth
                    <a class="header-link" href="{{ route('conta.pedidos') }}"><x-icon name="user" /><span class="action-label">Meus pedidos</span></a>
                    @if(auth()->user()->isAdmin())
                        <a class="header-link" href="{{ route('admin.dashboard') }}"><x-icon name="grid" /><span class="action-label">Painel</span></a>
                    @endif
                @else
                    <a class="header-link" href="{{ route('login') }}"><x-icon name="user" /><span class="action-label">Entrar</span></a>
                @endauth
                <a class="header-link cart-link" href="{{ route('carrinho.index') }}"><x-icon name="bag" /><span class="action-label">Sacola</span><span class="cart-count">{{ collect(session('cart', []))->sum('quantidade') }}</span></a>
            </div>
        </div>
    </header>

    @if(session('success') || session('error') || $errors->any())
        <div class="container flash-wrap">
            @if(session('success'))<div class="flash flash-success" role="status">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash flash-error" role="alert">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="flash flash-error" role="alert"><strong>Confira os dados informados:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        </div>
    @endif

    <main>@yield('content')</main>

    <x-site-footer />
</body>
</html>
