@extends('layouts.app')

@section('title', $produto->nome)
@section('content')
<div class="container breadcrumb"><a href="{{ route('home') }}">Início</a><span>/</span><a href="{{ route('vitrine', ['categoria' => $produto->categoria_id]) }}">{{ $produto->categoria->nome }}</a><span>/</span><span>{{ $produto->nome }}</span></div>
<section class="container product-detail" x-data="{ activeImage: 0, selectedSize: @js((string) old('tamanho', $produto->tamanhos[0] ?? '')) }">
    <div class="product-gallery">
        <div class="gallery-main">
            @if($produto->imagens->isNotEmpty())
                @foreach($produto->imagens as $image)<img x-show="activeImage === {{ $loop->index }}" src="{{ asset('storage/'.$image->caminho) }}" alt="{{ $produto->nome }} - imagem {{ $loop->iteration }}" @if(!$loop->first)style="display:none"@endif>@endforeach
            @else
                <img src="{{ asset('images/duno-shoe-placeholder.svg') }}" alt="{{ $produto->nome }}">
            @endif
        </div>
        @if($produto->imagens->count() > 1)<div class="gallery-thumbs">@foreach($produto->imagens as $image)<button type="button" @click="activeImage = {{ $loop->index }}" :class="{ 'is-active': activeImage === {{ $loop->index }} }"><img src="{{ asset('storage/'.$image->miniatura_caminho) }}" alt="Ver imagem {{ $loop->iteration }}"></button>@endforeach</div>@endif
    </div>
    <div class="product-detail-info">
        <a class="product-category" href="{{ route('vitrine', ['categoria' => $produto->categoria_id]) }}">{{ $produto->categoria->nome }}</a>
        <h1>{{ $produto->nome }}</h1>
        <div class="detail-price">@if($produto->preco_promocional)<span class="old-price">R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</span>@endif <strong>R$ {{ number_format((float) $produto->preco_atual, 2, ',', '.') }}</strong></div>
        <p class="product-description">{{ $produto->descricao }}</p>
        <form method="POST" action="{{ route('carrinho.add') }}" class="buy-form">
            @csrf
            <input type="hidden" name="produto_id" value="{{ $produto->id }}">
            <div class="size-label"><strong>Escolha o tamanho</strong><a href="#tamanhos">Guia de tamanhos</a></div>
            <div class="size-options">
                @foreach($produto->tamanhos as $size)
                    <label><input type="radio" name="tamanho" value="{{ $size }}" x-model="selectedSize" @checked(old('tamanho', $produto->tamanhos[0] ?? '') == $size)><span>{{ $size }}</span></label>
                @endforeach
            </div>
            @error('tamanho')<p class="field-error">{{ $message }}</p>@enderror
            <label class="quantity-label">Quantidade<input type="number" name="quantidade" value="{{ old('quantidade', 1) }}" min="1" max="10"></label>
            <p class="stock-note">{{ $produto->estoque > 0 ? 'Em estoque · '.$produto->estoque.' unidade(s)' : 'Produto indisponível no momento' }}</p>
            <button class="button button-yellow button-full" type="submit" @disabled($produto->estoque < 1)>Adicionar à sacola <span>→</span></button>
        </form>
        <div class="detail-promises"><p><span>✓</span> Compra demonstrativa segura</p><p><span>↺</span> Atendimento próximo e confiável</p></div>
    </div>
</section>
<section class="container size-guide" id="tamanhos"><strong>Guia rápido de tamanhos</strong><p>Confira a numeração disponível no produto. Para mais informações sobre ajuste e conforto, fale com nossa equipe.</p></section>
@endsection
