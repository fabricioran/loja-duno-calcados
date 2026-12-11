<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoRequest;
use App\Models\Categoria;
use App\Models\ImagemProduto;
use App\Models\Produto;
use App\Services\ProdutoImagemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProdutoController extends Controller
{
    public function index(): View
    {
        $produtos = Produto::query()->with('categoria')->latest()->paginate(20);

        return view('admin.produtos.index', compact('produtos'));
    }

    public function create(): View
    {
        $categorias = Categoria::query()->where('ativa', true)->orderBy('nome')->get();

        return view('admin.produtos.form', ['produto' => new Produto, 'categorias' => $categorias]);
    }

    public function store(ProdutoRequest $request, ProdutoImagemService $images): RedirectResponse
    {
        $data = $this->productData($request);
        $uploads = $this->storeUploads($request, $images);

        try {
            $produto = DB::transaction(function () use ($data, $uploads) {
                $produto = Produto::create([
                    ...$data,
                    'slug' => $this->uniqueSlug($data['nome']),
                ]);
                $produto->imagens()->createMany($uploads);

                return $produto;
            });
        } catch (Throwable $exception) {
            $this->deleteUploads($uploads, $images);
            throw $exception;
        }

        return redirect()->route('admin.produtos.edit', $produto)->with('success', 'Produto cadastrado.');
    }

    public function edit(Produto $produto): View
    {
        $produto->load('imagens');
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('admin.produtos.form', compact('produto', 'categorias'));
    }

    public function update(ProdutoRequest $request, Produto $produto, ProdutoImagemService $images): RedirectResponse
    {
        $data = $this->productData($request);
        $data['slug'] = $this->uniqueSlug($data['nome'], $produto->id);
        $nextOrder = ($produto->imagens()->max('ordem') ?? -1) + 1;
        $uploads = $this->storeUploads($request, $images, $nextOrder);
        $oldImages = collect();

        try {
            DB::transaction(function () use ($data, $uploads, $request, $produto, &$oldImages) {
                $produto->update($data);
                $imageIds = $request->validated('remover_imagens', []);
                $oldImages = $produto->imagens()->whereIn('id', $imageIds)->get();
                $produto->imagens()->whereIn('id', $imageIds)->delete();
                $produto->imagens()->createMany($uploads);
            });
        } catch (Throwable $exception) {
            $this->deleteUploads($uploads, $images);
            throw $exception;
        }

        foreach ($oldImages as $image) {
            $images->delete($image->caminho, $image->miniatura_caminho);
        }

        return redirect()->route('admin.produtos.edit', $produto)->with('success', 'Produto atualizado.');
    }

    public function destroy(Produto $produto, ProdutoImagemService $images): RedirectResponse
    {
        $paths = $produto->imagens->flatMap(fn (ImagemProduto $image) => [
            $image->caminho,
            $image->miniatura_caminho,
        ])->all();
        $produto->delete();
        $images->delete(...$paths);

        return redirect()->route('admin.produtos.index')->with('success', 'Produto removido.');
    }

    private function productData(ProdutoRequest $request): array
    {
        $data = $request->safe()->only([
            'nome',
            'descricao',
            'preco',
            'preco_promocional',
            'categoria_id',
            'tamanhos',
            'estoque',
        ]);
        $data['tamanhos'] = array_map('intval', $data['tamanhos']);
        $data['destaque'] = $request->boolean('destaque');
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    private function storeUploads(ProdutoRequest $request, ProdutoImagemService $images, int $startingOrder = 0): array
    {
        $stored = [];

        try {
            foreach ($request->file('imagens', []) as $index => $upload) {
                $stored[] = [...$images->store($upload), 'ordem' => $startingOrder + $index];
            }
        } catch (Throwable $exception) {
            $this->deleteUploads($stored, $images);
            throw $exception;
        }

        return $stored;
    }

    private function deleteUploads(array $uploads, ProdutoImagemService $images): void
    {
        foreach ($uploads as $upload) {
            $images->delete($upload['caminho'], $upload['miniatura_caminho']);
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produto';
        $slug = $base;
        $suffix = 2;

        while (Produto::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
