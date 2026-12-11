<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administração') · DUNO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-shell" x-data="{ sidebarOpen: false }">
        <aside class="admin-sidebar" :class="{ 'sidebar-open': sidebarOpen }">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}"><x-duno-logo /></a>
            <span class="sidebar-caption">ESPAÇO DE GESTÃO</span>
            <nav class="sidebar-nav" aria-label="Navegação administrativa">
                <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])><x-icon name="grid" />Visão geral</a>
                <span class="sidebar-group-title">CATÁLOGO</span>
                <a href="{{ route('admin.produtos.index') }}" @class(['is-active' => request()->routeIs('admin.produtos.*')])><x-icon name="package" />Produtos</a>
                <a href="{{ route('admin.categorias.index') }}" @class(['is-active' => request()->routeIs('admin.categorias.*')])><x-icon name="tag" />Categorias</a>
                <span class="sidebar-group-title">OPERAÇÃO</span>
                <a href="{{ route('admin.pedidos.index') }}" @class(['is-active' => request()->routeIs('admin.pedidos.*')])><x-icon name="truck" />Pedidos</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="{{ route('home') }}"><x-icon name="arrow" />Ver loja</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><x-icon name="logout" />Sair da administração</button></form>
                <div class="sidebar-user"><span class="sidebar-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>Administrador</small></span></div>
            </div>
        </aside>
        <div class="admin-sidebar-scrim" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" style="display:none"></div>
        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-menu-button" type="button" @click="sidebarOpen = !sidebarOpen" :aria-label="sidebarOpen ? 'Fechar menu' : 'Abrir menu'"><x-icon name="menu" /></button>
                <span>@yield('breadcrumb', 'PAINEL DUNO')</span>
                <a href="{{ route('home') }}">Ver loja <x-icon name="arrow" size="16" /></a>
            </header>
            @if(session('success') || session('error') || $errors->any())
                <div class="admin-flashes">
                    @if(session('success'))<div class="flash flash-success" role="status">{{ session('success') }}</div>@endif
                    @if(session('error'))<div class="flash flash-error" role="alert">{{ session('error') }}</div>@endif
                    @if($errors->any())<div class="flash flash-error" role="alert"><strong>Confira os dados:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                </div>
            @endif
            <main class="admin-main-content">@yield('content')</main>
        </div>
    </div>
</body>
</html>
