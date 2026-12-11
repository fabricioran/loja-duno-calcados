<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VitrineController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'busca' => ['sometimes', 'nullable', 'string', 'max:100'],
            'categoria' => ['sometimes', 'nullable', 'integer', 'exists:categorias,id'],
            'preco_min' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'preco_max' => ['sometimes', 'nullable', 'numeric', 'min:0', 'gte:preco_min'],
            'tamanho' => ['sometimes', 'nullable', 'integer', 'between:16,50'],
            'ordem' => ['sometimes', 'nullable', 'in:recentes,menor_preco,maior_preco,mais_vendidos'],
        ]);

        $produtos = Produto::query()
            ->where('ativo', true)
            ->with(['imagens', 'categoria'])
            ->when($filters['busca'] ?? null, fn ($query, $busca) => $query->where('nome', 'like', '%'.$busca.'%'))
            ->when($filters['categoria'] ?? null, fn ($query, $categoria) => $query->where('categoria_id', $categoria))
            ->when(isset($filters['preco_min']), fn ($query) => $query->whereRaw('COALESCE(preco_promocional, preco) >= ?', [$filters['preco_min']]))
            ->when(isset($filters['preco_max']), fn ($query) => $query->whereRaw('COALESCE(preco_promocional, preco) <= ?', [$filters['preco_max']]))
            ->when(isset($filters['tamanho']), fn ($query) => $query->whereJsonContains('tamanhos', (int) $filters['tamanho']))
            ->when(($filters['ordem'] ?? 'recentes') === 'menor_preco', fn ($query) => $query->orderByRaw('COALESCE(preco_promocional, preco) asc'))
            ->when(($filters['ordem'] ?? null) === 'maior_preco', fn ($query) => $query->orderByRaw('COALESCE(preco_promocional, preco) desc'))
            ->when(($filters['ordem'] ?? null) === 'mais_vendidos', fn ($query) => $query->orderByDesc('vendas'))
            ->when(($filters['ordem'] ?? 'recentes') === 'recentes', fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $categorias = Categoria::query()->where('ativa', true)->orderBy('nome')->get();

        return view('site.vitrine', compact('produtos', 'categorias', 'filters'));
    }

    public function show(string $slug): View
    {
        $produto = Produto::query()
            ->where('slug', $slug)
            ->where('ativo', true)
            ->with(['imagens', 'categoria'])
            ->firstOrFail();

        return view('site.produto', compact('produto'));
    }
}
