@extends('layouts.admin')

@section('title', ($produto->exists ? 'Editar produto' : 'Novo produto').' · Administração')
@section('breadcrumb', 'CATÁLOGO / PRODUTOS')
@section('content')
<div class="admin-content">
    <div class="admin-page-heading"><div><span class="eyebrow">CATÁLOGO DUNO</span><h1>{{ $produto->exists ? 'Editar produto' : 'Cadastrar produto' }}</h1><p>As alterações serão refletidas na vitrine da loja.</p></div><a class="admin-inline-link" href="{{ route('admin.produtos.index') }}">← Voltar para produtos</a></div>
    @if($categorias->isEmpty())<div class="flash flash-error">Cadastre uma categoria antes de criar produtos. <a href="{{ route('admin.categorias.index') }}">Gerenciar categorias →</a></div>@endif
    <form class="admin-form" action="{{ $produto->exists ? route('admin.produtos.update', $produto) : route('admin.produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($produto->exists)@method('PUT')@endif
        <div class="form-grid">
            <label class="span-2">Nome do produto<input type="text" name="nome" value="{{ old('nome', $produto->nome) }}" required maxlength="160">@error('nome')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Categoria<select name="categoria_id" required><option value="">Selecione uma categoria</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>{{ $categoria->nome }}</option>@endforeach</select>@error('categoria_id')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Preço (R$)<input type="number" name="preco" value="{{ old('preco', $produto->preco) }}" min="0" max="99999999.99" step="0.01" required>@error('preco')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Preço promocional (R$)<input type="number" name="preco_promocional" value="{{ old('preco_promocional', $produto->preco_promocional) }}" min="0" step="0.01">@error('preco_promocional')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Estoque total<input type="number" name="estoque" value="{{ old('estoque', $produto->estoque ?? 0) }}" min="0" max="100000" required>@error('estoque')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label class="span-2">Descrição<textarea name="descricao" rows="5" required maxlength="10000">{{ old('descricao', $produto->descricao) }}</textarea>@error('descricao')<small class="field-error">{{ $message }}</small>@enderror</label>
            <fieldset class="span-2 sizes-field"><legend>Tamanhos disponíveis</legend><div class="size-options admin-size-options">
                @foreach(range(16, 50) as $size)<label><input type="checkbox" name="tamanhos[]" value="{{ $size }}" @checked(in_array($size, array_map('intval', old('tamanhos', $produto->tamanhos ?? [])), true))><span>{{ $size }}</span></label>@endforeach
            </div>@error('tamanhos')<small class="field-error">{{ $message }}</small>@enderror @error('tamanhos.*')<small class="field-error">{{ $message }}</small>@enderror</fieldset>
            <label class="span-2">Fotos do produto <span class="input-hint">Até 8 imagens, JPG/PNG/WebP, 5 MB cada. As imagens serão redimensionadas automaticamente.</span><input type="file" name="imagens[]" accept="image/jpeg,image/png,image/webp" multiple>@error('imagens.*')<small class="field-error">{{ $message }}</small>@enderror</label>
            @if($produto->exists && $produto->imagens->isNotEmpty())
                <fieldset class="span-2 existing-images"><legend>Fotos cadastradas — marque as que deseja remover</legend><div class="existing-image-grid">
                    @foreach($produto->imagens as $image)<label><img src="{{ asset('storage/'.$image->miniatura_caminho) }}" alt="Foto do produto"><span><input type="checkbox" name="remover_imagens[]" value="{{ $image->id }}"> Remover foto</span></label>@endforeach
                </div></fieldset>
            @endif
            <label class="check-label"><input type="checkbox" name="destaque" value="1" @checked(old('destaque', $produto->destaque))> Exibir como destaque</label>
            <label class="check-label"><input type="checkbox" name="ativo" value="1" @checked(old('ativo', $produto->exists ? $produto->ativo : true))> Produto ativo na loja</label>
        </div>
        <div class="form-actions"><a class="button button-outline" href="{{ route('admin.produtos.index') }}">Cancelar</a><button class="button button-primary" type="submit" @disabled($categorias->isEmpty())>{{ $produto->exists ? 'Salvar alterações' : 'Cadastrar produto' }}</button></div>
    </form>
</div>
@endsection
