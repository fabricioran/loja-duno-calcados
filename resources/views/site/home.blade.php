@extends('layouts.app')

@section('title', 'Calçados para ir mais longe')
@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">DUNO · SEU RITMO, SEU CAMINHO</span>
            <h1>O próximo passo<br>é <em>seu.</em></h1>
            <p>Calçados que acompanham cada conquista, do primeiro passo ao próximo grande destino.</p>
            <a class="button button-yellow" href="{{ route('vitrine') }}">Encontre o seu <span>→</span></a>
            <div class="hero-proof"><span>✓</span> Conforto para todos os dias <span>·</span> Estilo que vai com você</div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=1400&q=85" alt="Pessoas correndo ao ar livre com tênis esportivos">
            <div class="hero-image-label"><span>FEITO PARA IR</span><strong>MAIS LONGE.</strong></div>
        </div>
        <div class="hero-side">PASSO A PASSO · DUNO CALÇADOS</div>
    </section>

    <section class="container category-section" id="categorias">
        <div class="section-heading" data-reveal><div><span class="eyebrow">ENCONTRE O SEU ESTILO</span><h2>Feitos para cada caminho</h2></div><a class="text-link" href="{{ route('vitrine') }}">Ver coleção completa <x-icon name="arrow" size="16" /></a></div>
        <div class="category-grid">
            @forelse($categorias as $categoria)
                <a class="category-tile" href="{{ route('vitrine', ['categoria' => $categoria->id]) }}" data-reveal>
                    <span class="category-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div><h3>{{ $categoria->nome }}</h3><span>{{ $categoria->produtos_count }} modelos <b><x-icon name="arrow" size="14" /></b></span></div>
                </a>
            @empty
                <p class="empty-state">Novas categorias chegando em breve.</p>
            @endforelse
        </div>
    </section>

    <section class="product-section">
        <div class="container">
            <div class="section-heading" data-reveal><div><span class="eyebrow">RECÉM-CHEGADOS</span><h2>Novidades para você</h2></div><a class="text-link" href="{{ route('vitrine', ['ordem' => 'recentes']) }}">Ver todos <x-icon name="arrow" size="16" /></a></div>
            <div class="product-grid">
                @forelse($novidades as $produto)<x-produto-card :produto="$produto" />@empty
                    <p class="empty-state">Estamos preparando novidades. Volte em breve!</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="best-section">
        <div class="container">
            <div class="section-heading" data-reveal><div><span class="eyebrow">OS FAVORITOS DA DUNO</span><h2>Mais escolhidos</h2></div><a class="text-link" href="{{ route('vitrine', ['ordem' => 'mais_vendidos']) }}">Ver mais vendidos <x-icon name="arrow" size="16" /></a></div>
            <div class="product-grid">
                @forelse($maisVendidos as $produto)<x-produto-card :produto="$produto" />@empty
                    <p class="empty-state">Os favoritos da nossa comunidade aparecem aqui.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="brand-banner">
        <div class="container banner-inner"><span class="banner-mark">D</span><div><span class="eyebrow">PASSO A PASSO, DO SEU JEITO</span><h2>Conforto para acompanhar você.</h2><p>Descubra a coleção DUNO e escolha o próximo destino.</p></div><a class="button button-yellow" href="{{ route('vitrine') }}">Explorar calçados <span>→</span></a></div>
    </section>
@endsection
