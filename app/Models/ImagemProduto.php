<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImagemProduto extends Model
{
    use HasFactory;

    protected $table = 'imagens_produto';

    protected $fillable = ['produto_id', 'caminho', 'miniatura_caminho', 'ordem'];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }
}
