@extends('layouts.admin')

@section('title', 'Pedidos')
@section('breadcrumb', 'OPERAÇÃO / PEDIDOS')
@section('content')
<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">ACOMPANHE CADA ENTREGA</span><h1>Gestão de pedidos</h1><p>Consulte as compras e atualize o andamento de cada pedido.</p></div>
    </div>
    <form class="order-filters" action="{{ route('admin.pedidos.index') }}" method="GET">
        <label>Buscar pedido ou cliente<input type="search" name="busca" value="{{ $filters['busca'] ?? '' }}" placeholder="Nome, e-mail ou código"></label>
        <label>Status<select name="status"><option value="">Todos os status</option>@foreach(\App\Models\Pedido::STATUS_LABELS as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></label>
        <button class="button button-primary" type="submit"><x-icon name="search" size="16" />Filtrar</button>
        @if($filters !== [])<a href="{{ route('admin.pedidos.index') }}">Limpar filtros</a>@endif
    </form>
    <section class="admin-panel order-table-panel">
        @if($pedidos->isEmpty())
            <div class="empty-state"><x-icon name="package" size="32" /><h2>Nenhum pedido encontrado</h2><p>Os novos pedidos aparecerão nesta lista.</p></div>
        @else
            <div class="table-wrap"><table><thead><tr><th>Pedido / data</th><th>Cliente</th><th>Itens</th><th>Total</th><th>Status</th><th>Atualizar</th></tr></thead><tbody>
                @foreach($pedidos as $pedido)
                    <tr>
                        <td><strong>#{{ Str::limit($pedido->codigo, 8, '') }}</strong><small class="table-sub">{{ $pedido->created_at->format('d/m/Y H:i') }}</small></td>
                        <td><strong>{{ $pedido->cliente_nome }}</strong><small class="table-sub">{{ $pedido->cliente_email }}</small></td>
                        <td>{{ $pedido->itens->sum('quantidade') }}</td>
                        <td><strong>R$ {{ number_format((float) $pedido->total, 2, ',', '.') }}</strong></td>
                        <td><span @class(['status-pill', 'order-status-shipped' => $pedido->status === 'enviado', 'order-status-delivered' => $pedido->status === 'entregue'])>{{ \App\Models\Pedido::STATUS_LABELS[$pedido->status] ?? ucfirst($pedido->status) }}</span></td>
                        <td>
                            @if($pedido->nextStatuses() !== [])
                                <form action="{{ route('admin.pedidos.status', $pedido) }}" method="POST" class="status-update-form">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="status-{{ $pedido->id }}">Próximo status de {{ $pedido->cliente_nome }}</label>
                                    <select id="status-{{ $pedido->id }}" name="status">@foreach($pedido->nextStatuses() as $status)<option value="{{ $status }}">{{ \App\Models\Pedido::STATUS_LABELS[$status] }}</option>@endforeach</select>
                                    <button class="icon-button" type="submit" aria-label="Atualizar status do pedido"><x-icon name="check" size="17" /></button>
                                </form>
                            @else
                                <span class="order-complete"><x-icon name="check" size="15" />Finalizado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $pedidos->links() }}</div>
        @endif
    </section>
</div>
@endsection
