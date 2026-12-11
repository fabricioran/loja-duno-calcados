<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('nome', 160);
            $table->string('slug', 180)->unique();
            $table->text('descricao');
            $table->decimal('preco', 10, 2);
            $table->decimal('preco_promocional', 10, 2)->nullable();
            $table->json('tamanhos');
            $table->unsignedInteger('estoque')->default(0);
            $table->unsignedInteger('vendas')->default(0);
            $table->boolean('destaque')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'destaque']);
            $table->index(['categoria_id', 'ativo']);
            $table->index(['preco', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
