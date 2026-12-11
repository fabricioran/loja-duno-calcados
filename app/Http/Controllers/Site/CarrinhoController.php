<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function index(Request $request): View
    {
        $items = $this->cartItems($request);
        $totalCents = collect($items)->sum(
            fn (array $item) => (int) round((float) ($item['produto']?->preco_atual ?? 0) * 100) * $item['quantidade'],
        );

        return view('site.carrinho', [
            'items' => $items,
            'total' => number_format($totalCents / 100, 2, '.', ''),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'produto_id' => ['required', 'integer', 'exists:produtos,id'],
            'tamanho' => ['required', 'integer', 'between:16,50'],
            'quantidade' => ['required', 'integer', 'between:1,10'],
        ]);
        $produto = Produto::query()->where('ativo', true)->findOrFail($data['produto_id']);
        $this->assertAvailable($produto, (int) $data['tamanho'], (int) $data['quantidade']);

        $cart = $request->session()->get('cart', []);
        $key = $this->cartKey($produto->id, (int) $data['tamanho']);
        $newQuantity = ($cart[$key]['quantidade'] ?? 0) + (int) $data['quantidade'];
        $this->assertAvailable($produto, (int) $data['tamanho'], $newQuantity);
        $cart[$key] = [
            'produto_id' => $produto->id,
            'tamanho' => (int) $data['tamanho'],
            'quantidade' => $newQuantity,
        ];
        $request->session()->put('cart', $cart);

        return redirect()->route('carrinho.index')->with('success', 'Produto adicionado ao carrinho.');
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['quantidade' => ['required', 'integer', 'between:1,10']]);
        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$key]), 404);

        $entry = $cart[$key];
        $produto = Produto::query()->where('ativo', true)->findOrFail($entry['produto_id']);
        $this->assertAvailable($produto, (int) $entry['tamanho'], (int) $data['quantidade']);
        $cart[$key]['quantidade'] = (int) $data['quantidade'];
        $request->session()->put('cart', $cart);

        return redirect()->route('carrinho.index')->with('success', 'Carrinho atualizado.');
    }

    public function remove(Request $request, string $key): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$key]), 404);
        unset($cart[$key]);
        $request->session()->put('cart', $cart);

        return redirect()->route('carrinho.index')->with('success', 'Produto removido do carrinho.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);
        if ($items === []) {
            return redirect()->route('carrinho.index')->with('error', 'Adicione um produto antes de finalizar.');
        }
        if (collect($items)->contains(fn (array $item) => ! $item['disponivel'])) {
            return redirect()->route('carrinho.index')->with('error', 'Revise os itens indisponíveis antes de finalizar.');
        }

        return view('site.checkout', compact('items'));
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $customer = $request->validate([
            'cliente_nome' => ['required', 'string', 'max:160'],
            'cliente_email' => ['required', 'email', 'max:190'],
        ]);
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            throw ValidationException::withMessages(['cart' => 'Seu carrinho está vazio.']);
        }

        $order = DB::transaction(function () use ($request, $cart, $customer) {
            $lines = [];
            $totalCents = 0;

            foreach ($cart as $entry) {
                $produto = Produto::query()->lockForUpdate()->findOrFail($entry['produto_id']);
                $this->assertAvailable($produto, (int) $entry['tamanho'], (int) $entry['quantidade']);
                $price = number_format((float) $produto->preco_atual, 2, '.', '');
                $totalCents += (int) round((float) $price * 100) * (int) $entry['quantidade'];
                $lines[] = [$produto, $entry, $price];
            }

            $order = Pedido::create([
                'codigo' => (string) Str::uuid(),
                'user_id' => $request->user()?->id,
                'cliente_nome' => $customer['cliente_nome'],
                'cliente_email' => mb_strtolower($customer['cliente_email']),
                'status' => 'simulado',
                'total' => number_format($totalCents / 100, 2, '.', ''),
            ]);

            foreach ($lines as [$produto, $entry, $price]) {
                $order->itens()->create([
                    'produto_id' => $produto->id,
                    'produto_nome' => $produto->nome,
                    'tamanho' => (int) $entry['tamanho'],
                    'quantidade' => (int) $entry['quantidade'],
                    'preco_unitario' => $price,
                ]);
                $produto->decrement('estoque', (int) $entry['quantidade']);
                $produto->increment('vendas', (int) $entry['quantidade']);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('checkout.obrigado', $order->codigo)
            ->with('success', 'Pedido de demonstração registrado. Nenhum pagamento foi realizado.');
    }

    public function thankYou(string $codigo): View
    {
        $order = Pedido::query()->where('codigo', $codigo)->firstOrFail();

        return view('site.obrigado', compact('order'));
    }

    private function cartItems(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        if (! is_array($cart)) {
            return [];
        }

        $validEntries = collect($cart)->filter(function ($entry, $key) {
            if (! is_array($entry)) {
                return false;
            }

            $productId = filter_var($entry['produto_id'] ?? null, FILTER_VALIDATE_INT);
            $size = filter_var($entry['tamanho'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($entry['quantidade'] ?? null, FILTER_VALIDATE_INT);

            return $productId !== false
                && $productId > 0
                && $size !== false
                && $size >= 16
                && $size <= 50
                && $quantity !== false
                && $quantity >= 1
                && $quantity <= 10
                && $key === $this->cartKey($productId, $size);
        });

        $products = Produto::query()
            ->with('imagens')
            ->whereIn('id', $validEntries->pluck('produto_id')->unique())
            ->get()
            ->keyBy('id');

        $items = [];

        foreach ($validEntries as $key => $entry) {
            $produto = $products->get((int) $entry['produto_id']);
            $available = $produto !== null
                && $produto->ativo
                && in_array((int) $entry['tamanho'], array_map('intval', $produto->tamanhos), true)
                && $produto->estoque >= (int) $entry['quantidade'];
            $items[] = [
                'key' => $key,
                'produto' => $produto,
                'tamanho' => (int) $entry['tamanho'],
                'quantidade' => (int) $entry['quantidade'],
                'disponivel' => $available,
            ];
        }

        return $items;
    }

    private function assertAvailable(Produto $produto, int $size, int $quantity): void
    {
        if (! $produto->ativo
            || $size < 16
            || $size > 50
            || ! in_array($size, array_map('intval', $produto->tamanhos), true)) {
            throw ValidationException::withMessages(['tamanho' => 'Este tamanho não está disponível para o produto.']);
        }

        if ($quantity < 1 || $quantity > 10) {
            throw ValidationException::withMessages(['quantidade' => 'A quantidade deve estar entre 1 e 10 unidades por tamanho.']);
        }

        if ($quantity > $produto->estoque) {
            throw ValidationException::withMessages(['quantidade' => 'Não há estoque suficiente para esta quantidade.']);
        }
    }

    private function cartKey(int $productId, int $size): string
    {
        return $productId.':'.$size;
    }
}
