<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagens_produto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained('produtos')->cascadeOnDelete();
            $table->string('caminho');
            $table->string('miniatura_caminho');
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();

            $table->index(['produto_id', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagens_produto');
    }
};
