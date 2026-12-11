@extends('layouts.app')

@section('title', 'Finalizar pedido')
@section('content')
<section class="container checkout-page">
    <div class="section-heading"><div><span class="eyebrow">SÓ MAIS UM PASSO</span><h1>Finalizar pedido</h1></div><a class="text-link" href="{{ route('carrinho.index') }}">← Voltar à sacola</a></div>
    <div class="cart-layout checkout-layout">
        <form class="checkout-form" action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <h2>Seus dados</h2>
            <p>Preencha para registrar o pedido demonstrativo. Nenhum pagamento será processado.</p>
            <label>Nome completo<input type="text" name="cliente_nome" value="{{ old('cliente_nome', auth()->user()?->name) }}" autocomplete="name" required maxlength="160"></label>
            @error('cliente_nome')<p class="field-error">{{ $message }}</p>@enderror
            <label>E-mail<input type="email" name="cliente_email" value="{{ old('cliente_email', auth()->user()?->email) }}" autocomplete="email" required maxlength="190"></label>
            @error('cliente_email')<p class="field-error">{{ $message }}</p>@enderror
            @error('cart')<p class="field-error">{{ $message }}</p>@enderror
            <button class="button button-yellow button-full" type="submit">Confirmar pedido de demonstração</button>
        </form>
        <aside class="order-summary"><span class="eyebrow">SEU PEDIDO</span>
            @foreach($items as $item)<div class="summary-line"><span>{{ $item['produto']->nome }} · {{ $item['quantidade'] }} un. · tam. {{ $item['tamanho'] }}</span><strong>R$ {{ number_format((float) $item['produto']->preco_atual * $item['quantidade'], 2, ',', '.') }}</strong></div>@endforeach
            <p class="summary-note">O estoque é reservado somente quando você confirma o pedido.</p>
        </aside>
    </div>
</section>
@endsection
