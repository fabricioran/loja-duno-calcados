@extends('layouts.admin')

@section('title', 'Produtos · Administração')
@section('breadcrumb', 'CATÁLOGO / PRODUTOS')
@section('content')
<div class="admin-content">
    <div class="admin-page-heading"><div><span class="eyebrow">CATÁLOGO</span><h1>Produtos</h1><p>Gerencie os modelos, preços e disponibilidade da sua vitrine.</p></div><a class="button button-primary" href="{{ route('admin.produtos.create') }}">+ Cadastrar produto</a></div>
    <div class="admin-panel">
        @if($produtos->isEmpty())<p class="empty-state">Nenhum produto cadastrado. Comece adicionando o primeiro.</p>
        @else
            <div class="table-wrap"><table><thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th>Ações</th></tr></thead><tbody>
                @foreach($produtos as $produto)<tr>
                    <td><strong>{{ $produto->nome }}</strong><small class="table-sub">{{ $produto->slug }}</small></td><td>{{ $produto->categoria->nome }}</td><td>R$ {{ number_format((float) $produto->preco_atual, 2, ',', '.') }}</td><td><span @class(['stock-count', 'stock-low' => $produto->estoque <= 5])>{{ $produto->estoque }} un.</span></td>
                    <td><span class="status-pill {{ $produto->ativo ? '' : 'status-off' }}">{{ $produto->ativo ? 'Ativo' : 'Inativo' }}</span></td>
                    <td class="table-actions"><a href="{{ route('admin.produtos.edit', $produto) }}">Editar</a><form action="{{ route('admin.produtos.destroy', $produto) }}" method="POST" onsubmit="return confirm('Remover este produto?')">@csrf @method('DELETE')<button type="submit">Excluir</button></form></td>
                </tr>@endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $produtos->links() }}</div>
        @endif
    </div>
</div>
@endsection
