@extends('layouts.admin')

@section('title', 'Categorias · Administração')
@section('breadcrumb', 'CATÁLOGO / CATEGORIAS')
@section('content')
<div class="admin-content">
    <div class="admin-page-heading"><div><span class="eyebrow">ORGANIZAÇÃO DO CATÁLOGO</span><h1>Categorias</h1><p>Agrupe seus produtos para facilitar a descoberta na loja.</p></div></div>
    <div class="category-admin-layout">
        <form class="admin-panel category-create" action="{{ route('admin.categorias.store') }}" method="POST">
            @csrf<h2>Nova categoria</h2>
            <label>Nome<input name="nome" value="{{ old('nome') }}" maxlength="100" required></label>@error('nome')<small class="field-error">{{ $message }}</small>@enderror
            <label>Descrição<textarea name="descricao" rows="3" maxlength="500">{{ old('descricao') }}</textarea></label>
            <label class="check-label"><input type="checkbox" name="ativa" value="1" checked> Categoria ativa</label>
            <button class="button button-primary" type="submit">Criar categoria</button>
        </form>
        <div class="admin-panel">
            <h2>Categorias cadastradas</h2>
            @forelse($categorias as $categoria)
                <form class="category-row" action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="category-row-fields"><label>Nome<input name="nome" value="{{ $categoria->nome }}" maxlength="100" required></label><label>Descrição<input name="descricao" value="{{ $categoria->descricao }}" maxlength="500"></label></div>
                    <label class="check-label"><input type="checkbox" name="ativa" value="1" @checked($categoria->ativa)> Ativa</label>
                    <span class="category-count">{{ $categoria->produtos_count }} produto(s)</span>
                    <div class="table-actions"><button type="submit">Salvar</button></div>
                </form>
                @if($categoria->produtos_count === 0)<form class="category-delete" action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST">@csrf @method('DELETE')<button type="submit">Excluir {{ $categoria->nome }}</button></form>@endif
            @empty<p class="empty-state">Ainda não há categorias cadastradas.</p>
            @endforelse
            <div class="pagination-wrap">{{ $categorias->links() }}</div>
        </div>
    </div>
</div>
@endsection
