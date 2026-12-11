@extends('layouts.admin')

@section('title', 'Painel administrativo')
@section('breadcrumb', 'VISÃO GERAL')
@section('content')
<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">RESUMO DA LOJA</span><h1>Visão geral</h1><p>Um panorama rápido da operação da DUNO.</p></div>
        <a class="button button-primary" href="{{ route('admin.produtos.create') }}">+ Novo produto</a>
    </div>
    <div class="metrics-grid">
        <article class="metric-card"><span><x-icon name="package" size="17" /> Produtos cadastrados</span><strong>{{ $metrics['produtos'] }}</strong><a href="{{ route('admin.produtos.index') }}">Gerenciar produtos <x-icon name="arrow" size="14" /></a></article>
        <article class="metric-card"><span><x-icon name="bag" size="17" /> Pedidos registrados</span><strong>{{ $metrics['pedidos'] }}</strong><small>Pedidos de demonstração</small></article>
        <article class="metric-card"><span><x-icon name="tag" size="17" /> Total em pedidos no mês</span><strong>R$ {{ number_format((float) $metrics['vendas_mes'], 2, ',', '.') }}</strong><small>Valores simulados</small></article>
        <article class="metric-card"><span><x-icon name="clock" size="17" /> Aguardando envio</span><strong>{{ $metrics['pedidos_pendentes'] }}</strong><a href="{{ route('admin.pedidos.index', ['status' => 'simulado']) }}">Acompanhar pedidos <x-icon name="arrow" size="14" /></a></article>
    </div>
    <div class="admin-panel">
        <div class="admin-panel-heading"><div><span class="eyebrow">MOVIMENTAÇÃO RECENTE</span><h2>Últimos pedidos</h2></div><a class="admin-inline-link" href="{{ route('admin.pedidos.index') }}">Ver todos os pedidos <x-icon name="arrow" size="15" /></a></div>
        @if($pedidos->isEmpty())<p class="empty-state">Ainda não há pedidos registrados.</p>
        @else
            <div class="table-wrap"><table><thead><tr><th>Pedido</th><th>Cliente</th><th>Itens</th><th>Total</th><th>Status</th><th>Data</th></tr></thead><tbody>
                @foreach($pedidos as $pedido)<tr><td><code>{{ Str::limit($pedido->codigo, 8, '') }}</code></td><td>{{ $pedido->cliente_nome }}<small class="table-sub">{{ $pedido->cliente_email }}</small></td><td>{{ $pedido->itens->sum('quantidade') }}</td><td>R$ {{ number_format((float) $pedido->total, 2, ',', '.') }}</td><td><span class="status-pill">{{ \App\Models\Pedido::STATUS_LABELS[$pedido->status] ?? ucfirst($pedido->status) }}</span></td><td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td></tr>@endforeach
            </tbody></table></div>
        @endif
    </div>
</div>
@endsection
