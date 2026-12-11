<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::query()->where('ativa', true)->withCount([
            'produtos' => fn ($query) => $query->where('ativo', true),
        ])->orderBy('nome')->get();

        $novidades = Produto::query()
            ->where('ativo', true)
            ->with(['imagens', 'categoria'])
            ->latest()
            ->take(8)
            ->get();

        $maisVendidos = Produto::query()
            ->where('ativo', true)
            ->with(['imagens', 'categoria'])
            ->orderByDesc('vendas')
            ->take(4)
            ->get();

        return view('site.home', compact('categorias', 'novidades', 'maisVendidos'));
    }
}
