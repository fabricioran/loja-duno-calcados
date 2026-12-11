<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categorias = [];

        foreach (['Masculino', 'Feminino', 'Infantil'] as $nome) {
            $slug = Str::slug($nome);
            $categorias[$slug] = Categoria::query()->firstOrCreate(
                ['slug' => $slug],
                ['nome' => $nome, 'ativa' => true],
            );
        }

        $produtos = [
            [
                'nome' => 'DUNO Runner Move',
                'categoria' => 'masculino',
                'descricao' => 'Leveza, amortecimento e conforto para acompanhar sua rotina e cada novo desafio.',
                'preco' => 289.90,
                'preco_promocional' => 249.90,
                'tamanhos' => [38, 39, 40, 41, 42, 43, 44],
                'estoque' => 18,
                'vendas' => 48,
                'destaque' => true,
            ],
            [
                'nome' => 'DUNO Essencial Casual',
                'categoria' => 'feminino',
                'descricao' => 'Um essencial versátil com conforto para seus compromissos do dia a dia.',
                'preco' => 219.90,
                'preco_promocional' => null,
                'tamanhos' => [34, 35, 36, 37, 38, 39],
                'estoque' => 14,
                'vendas' => 32,
                'destaque' => true,
            ],
            [
                'nome' => 'DUNO Mini Conforto',
                'categoria' => 'infantil',
                'descricao' => 'Prático, leve e confortável para acompanhar os pequenos em todas as aventuras.',
                'preco' => 159.90,
                'preco_promocional' => null,
                'tamanhos' => [27, 28, 29, 30, 31, 32, 33],
                'estoque' => 20,
                'vendas' => 27,
                'destaque' => false,
            ],
            [
                'nome' => 'DUNO Urban Street',
                'categoria' => 'masculino',
                'descricao' => 'Visual urbano e estrutura confortável para caminhar pela cidade com estilo.',
                'preco' => 259.90,
                'preco_promocional' => null,
                'tamanhos' => [38, 39, 40, 41, 42, 43],
                'estoque' => 11,
                'vendas' => 19,
                'destaque' => false,
            ],
        ];

        foreach ($produtos as $dados) {
            $categoria = $categorias[$dados['categoria']];
            unset($dados['categoria']);

            Produto::query()->firstOrCreate(
                ['slug' => Str::slug($dados['nome'])],
                [...$dados, 'categoria_id' => $categoria->id, 'slug' => Str::slug($dados['nome']), 'ativo' => true],
            );
        }
    }
}
