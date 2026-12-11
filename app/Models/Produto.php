<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'nome',
        'slug',
        'descricao',
        'preco',
        'preco_promocional',
        'tamanhos',
        'estoque',
        'vendas',
        'destaque',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'tamanhos' => 'array',
            'destaque' => 'boolean',
            'ativo' => 'boolean',
            'preco' => 'decimal:2',
            'preco_promocional' => 'decimal:2',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function imagens(): HasMany
    {
        return $this->hasMany(ImagemProduto::class)->orderBy('ordem');
    }

    public function itensPedido(): HasMany
    {
        return $this->hasMany(ItemPedido::class);
    }

    public function getPrecoAtualAttribute(): string
    {
        return $this->preco_promocional ?? $this->preco;
    }
}
