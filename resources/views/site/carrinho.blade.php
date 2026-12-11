@extends('layouts.app')

@section('title', 'Minha sacola')
@section('content')
<section class="container checkout-page">
    <div class="section-heading"><div><span class="eyebrow">SEU PEDIDO</span><h1>Minha sacola</h1></div><a class="text-link" href="{{ route('vitrine') }}">Continuar comprando →</a></div>
    @if($items === [])
        <div class="empty-state cart-empty"><x-icon name="bag" size="36" /><h2>Sua sacola está esperando por você</h2><p>Encontre um par que acompanhe o seu caminho.</p><a class="button button-primary" href="{{ route('vitrine') }}">Explorar calçados</a></div>
    @else
        <div class="cart-layout">
            <div class="cart-lines">
                @foreach($items as $item)
                    <article class="cart-line">
                        @if($item['produto'] && $item['produto']->imagens->isNotEmpty())<img src="{{ asset('storage/'.$item['produto']->imagens->first()->miniatura_caminho) }}" alt="{{ $item['produto']->nome }}">
                        @else<img src="{{ asset('images/duno-shoe-placeholder.svg') }}" alt="Calçado">@endif
                        <div class="cart-line-info">
                            <h2>{{ $item['produto']?->nome ?? 'Produto indisponível' }}</h2><p>Tamanho {{ $item['tamanho'] }}</p>
                            @if(!$item['disponivel'])<p class="field-error">Este item não está mais disponível nesta quantidade.</p>@endif
                            @if($item['produto'])<strong>R$ {{ number_format((float) $item['produto']->preco_atual, 2, ',', '.') }}</strong>@endif
                        </div>
                        <div class="cart-line-actions">
                            @if($item['disponivel'])
                                <form action="{{ route('carrinho.update', $item['key']) }}" method="POST" class="cart-quantity">@csrf @method('PATCH')<label class="sr-only" for="qty-{{ $loop->index }}">Quantidade de {{ $item['produto']?->nome ?? 'produto' }}</label><input id="qty-{{ $loop->index }}" name="quantidade" type="number" value="{{ $item['quantidade'] }}" min="1" max="10"><div class="quantity-stepper"><button class="quantity-step" type="button" data-quantity-step="1" aria-label="Aumentar quantidade de {{ $item['produto']?->nome ?? 'produto' }}"><span aria-hidden="true">↑</span></button><button class="quantity-step" type="button" data-quantity-step="-1" aria-label="Diminuir quantidade de {{ $item['produto']?->nome ?? 'produto' }}"><span aria-hidden="true">↓</span></button></div><button class="quantity-submit" type="submit">Aplicar quantidade</button></form>
                            @endif
                            <form action="{{ route('carrinho.remove', $item['key']) }}" method="POST">@csrf @method('DELETE')<button class="remove-link" type="submit">Remover</button></form>
                        </div>
                    </article>
                @endforeach
            </div>
            <aside class="order-summary"><span class="eyebrow">RESUMO DO PEDIDO</span><div class="summary-row"><span>Subtotal</span><strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></div><div class="summary-row"><span>Frete</span><strong>A combinar</strong></div><p class="summary-note">Esta é uma simulação de checkout. Nenhuma cobrança será feita.</p><a class="button button-yellow button-full" href="{{ route('checkout') }}">Continuar para finalizar →</a></aside>
        </div>
    @endif
</section>
@endsection
