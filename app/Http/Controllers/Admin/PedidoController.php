<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PedidoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', 'string', Rule::in(array_keys(Pedido::STATUS_LABELS))],
            'busca' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $pedidos = Pedido::query()
            ->with('itens')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['busca'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('cliente_nome', 'like', '%'.$search.'%')
                        ->orWhere('cliente_email', 'like', '%'.$search.'%')
                        ->orWhere('codigo', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pedidos.index', compact('pedidos', 'filters'));
    }

    public function updateStatus(Request $request, Pedido $pedido): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pedido::STATUS_LABELS))],
        ]);

        DB::transaction(function () use ($pedido, $validated) {
            $lockedOrder = Pedido::query()->lockForUpdate()->findOrFail($pedido->id);

            if (! in_array($validated['status'], $lockedOrder->nextStatuses(), true)) {
                throw ValidationException::withMessages([
                    'status' => 'Esta alteração não é permitida para o status atual do pedido.',
                ]);
            }

            $lockedOrder->update(['status' => $validated['status']]);
        });

        return redirect()->route('admin.pedidos.index')->with('success', 'Status do pedido atualizado.');
    }
}
