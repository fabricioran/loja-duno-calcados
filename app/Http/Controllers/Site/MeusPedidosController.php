<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MeusPedidosController extends Controller
{
    public function index(Request $request): View
    {
        $pedidos = $request->user()
            ->pedidos()
            ->with('itens')
            ->latest()
            ->paginate(10);

        return view('site.meus-pedidos', compact('pedidos'));
    }
}
