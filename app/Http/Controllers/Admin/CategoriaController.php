<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::query()->withCount('produtos')->orderBy('nome')->paginate(20);

        return view('admin.categorias.index', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:100', 'unique:categorias,nome'],
            'descricao' => ['nullable', 'string', 'max:500'],
            'ativa' => ['sometimes', 'boolean'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['nome']);
        $data['ativa'] = $request->boolean('ativa');
        Categoria::create($data);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoria criada.');
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:100', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
            'descricao' => ['nullable', 'string', 'max:500'],
            'ativa' => ['sometimes', 'boolean'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['nome'], $categoria->id);
        $data['ativa'] = $request->boolean('ativa');
        $categoria->update($data);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('error', 'Remova ou mova os produtos desta categoria antes de excluí-la.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoria removida.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'categoria';
        $slug = $base;
        $suffix = 2;

        while (Categoria::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
