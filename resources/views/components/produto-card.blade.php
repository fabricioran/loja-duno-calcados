@props(['produto'])
<article class="product-card" data-reveal>
    <a class="product-image" href="{{ route('produto.show', $produto->slug) }}">
        @if($produto->imagens->isNotEmpty())
            <img src="{{ asset('storage/'.$produto->imagens->first()->miniatura_caminho) }}" alt="{{ $produto->nome }}" loading="lazy">
        @else
            <img src="{{ asset('images/duno-shoe-placeholder.svg') }}" alt="{{ $produto->nome }}" loading="lazy">
        @endif
        @if($produto->destaque)<span class="product-badge">Destaque</span>@endif
    </a>
    <button class="favorite-button" type="button" x-data="{ productId: {{ (int) $produto->id }} }" @click="$store.favorites.toggle(productId)" :aria-pressed="$store.favorites.has(productId).toString()" :aria-label="$store.favorites.has(productId) ? 'Remover dos favoritos' : 'Adicionar aos favoritos'" :class="{ 'is-favorite': $store.favorites.has(productId) }"><x-icon name="heart" size="18" /></button>
    <div class="product-info">
        <a class="product-category" href="{{ route('vitrine', ['categoria' => $produto->categoria_id]) }}">{{ $produto->categoria->nome }}</a>
        <h3><a href="{{ route('produto.show', $produto->slug) }}">{{ $produto->nome }}</a></h3>
        <div class="product-price">
            @if($produto->preco_promocional)<span class="old-price">R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</span>@endif
            <strong>R$ {{ number_format((float) $produto->preco_atual, 2, ',', '.') }}</strong>
        </div>
        <a class="product-card-link" href="{{ route('produto.show', $produto->slug) }}">Ver produto <x-icon name="arrow" size="16" /></a>
    </div>
</article>
