@extends('layouts.app')

@section('title', 'Meus pedidos')
@section('content')
<section class="container checkout-page account-orders">
    <div class="section-heading">
        <div><span class="eyebrow">SUA JORNADA DUNO</span><h1>Meus pedidos</h1></div>
        <a class="text-link" href="{{ route('vitrine') }}">Descobrir calçados <x-icon name="arrow" size="16" /></a>
    </div>
    @forelse($pedidos as $pedido)
        <article class="customer-order-card">
            <header><div><span>Pedido</span><strong>{{ Str::limit($pedido->codigo, 8, '') }}</strong></div><div><span>Realizado em</span><strong>{{ $pedido->created_at->format('d/m/Y') }}</strong></div><div><span>Status</span><strong class="order-status">{{ \App\Models\Pedido::STATUS_LABELS[$pedido->status] ?? ucfirst($pedido->status) }}</strong></div><div><span>Total</span><strong>R$ {{ number_format((float) $pedido->total, 2, ',', '.') }}</strong></div></header>
            <div class="customer-order-items">
                @foreach($pedido->itens as $item)
                    <p><span>{{ $item->produto_nome }} · tam. {{ $item->tamanho }} · {{ $item->quantidade }} un.</span><strong>R$ {{ number_format((float) $item->preco_unitario * $item->quantidade, 2, ',', '.') }}</strong></p>
                @endforeach
            </div>
        </article>
    @empty
        <div class="empty-state cart-empty"><x-icon name="bag" size="36" /><h2>Você ainda não tem pedidos</h2><p>Quando finalizar uma compra com esta conta, seus pedidos aparecerão aqui.</p><a class="button button-primary" href="{{ route('vitrine') }}">Explorar calçados</a></div>
    @endforelse
    <div class="pagination-wrap">{{ $pedidos->links() }}</div>
</section>
@endsection
