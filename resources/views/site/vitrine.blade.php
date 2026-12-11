@extends('layouts.app')

@section('title', 'Calçados')
@section('content')
<section class="page-heading"><div class="container"><span class="eyebrow">COLEÇÃO DUNO</span><h1>Calçados para ir mais longe</h1><p>Encontre conforto, estilo e o par que acompanha seu ritmo.</p></div></section>
<section class="container catalog-layout">
    <aside class="filter-panel">
        <h2>Filtrar produtos</h2>
        <form method="GET" action="{{ route('vitrine') }}" class="filter-form">
            <label>Buscar<input type="search" name="busca" value="{{ $filters['busca'] ?? '' }}" placeholder="Tênis, sandália..."></label>
            <label>Categoria<select name="categoria"><option value="">Todas</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(($filters['categoria'] ?? '') == $categoria->id)>{{ $categoria->nome }}</option>@endforeach</select></label>
            <div class="filter-pair"><label>Preço mín.<input type="number" step="0.01" min="0" name="preco_min" value="{{ $filters['preco_min'] ?? '' }}" placeholder="R$ 0"></label><label>Preço máx.<input type="number" step="0.01" min="0" name="preco_max" value="{{ $filters['preco_max'] ?? '' }}" placeholder="R$ 999"></label></div>
            <label>Tamanho<select name="tamanho"><option value="">Todos</option>@foreach(range(16, 50) as $size)<option value="{{ $size }}" @selected(($filters['tamanho'] ?? '') == $size)>{{ $size }}</option>@endforeach</select></label>
            <label>Ordenar por<select name="ordem"><option value="recentes">Mais recentes</option><option value="menor_preco" @selected(($filters['ordem'] ?? '') === 'menor_preco')>Menor preço</option><option value="maior_preco" @selected(($filters['ordem'] ?? '') === 'maior_preco')>Maior preço</option><option value="mais_vendidos" @selected(($filters['ordem'] ?? '') === 'mais_vendidos')>Mais vendidos</option></select></label>
            <button class="button button-primary button-full" type="submit">Aplicar filtros</button>
            <a class="clear-filter" href="{{ route('vitrine') }}">Limpar filtros</a>
        </form>
    </aside>
    <div class="catalog-results">
        <div class="results-heading"><p><strong>{{ $produtos->total() }}</strong> produto(s) encontrados</p></div>
        <div class="product-grid">
            @forelse($produtos as $produto)<x-produto-card :produto="$produto" />@empty
                <div class="empty-state"><h2>Nenhum calçado por aqui ainda</h2><p>Tente ajustar seus filtros ou volte para ver as novidades.</p><a class="text-link" href="{{ route('vitrine') }}">Limpar filtros →</a></div>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $produtos->links() }}</div>
    </div>
</section>
@endsection
