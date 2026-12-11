@extends('layouts.app')

@section('title', 'Pedido registrado')
@section('content')
<section class="container thank-you">
    <span class="thank-icon">✓</span><span class="eyebrow">PEDIDO REGISTRADO</span>
    <h1>Obrigado, {{ $order->cliente_nome }}!</h1>
    <p>Seu pedido de demonstração foi criado. Nenhum pagamento foi realizado.</p>
    <div class="order-code"><span>Código do pedido</span><strong>{{ $order->codigo }}</strong></div>
    <a class="button button-primary" href="{{ route('vitrine') }}">Continuar explorando</a>
</section>
@endsection
