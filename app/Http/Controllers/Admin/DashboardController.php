<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $metrics = [
            'produtos' => Produto::query()->count(),
            'pedidos' => Pedido::query()->count(),
            'pedidos_pendentes' => Pedido::query()->where('status', Pedido::STATUS_SIMULADO)->count(),
            'vendas_mes' => Pedido::query()->where('created_at', '>=', now()->startOfMonth())->sum('total'),
            'pedidos_hoje' => Pedido::query()->whereDate('created_at', $today)->count(),
        ];
        $pedidos = Pedido::query()->with('itens')->latest()->take(8)->get();

        return view('admin.dashboard', compact('metrics', 'pedidos'));
    }
}
