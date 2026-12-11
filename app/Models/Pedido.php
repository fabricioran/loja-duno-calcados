<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    public const STATUS_SIMULADO = 'simulado';

    public const STATUS_ENVIADO = 'enviado';

    public const STATUS_ENTREGUE = 'entregue';

    public const STATUS_LABELS = [
        self::STATUS_SIMULADO => 'Em separação',
        self::STATUS_ENVIADO => 'Enviado',
        self::STATUS_ENTREGUE => 'Entregue',
    ];

    protected $fillable = ['codigo', 'user_id', 'cliente_nome', 'cliente_email', 'status', 'total'];

    protected function casts(): array
    {
        return ['total' => 'decimal:2'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemPedido::class);
    }

    public function nextStatuses(): array
    {
        return match ($this->status) {
            self::STATUS_SIMULADO => [self::STATUS_ENVIADO],
            self::STATUS_ENVIADO => [self::STATUS_ENTREGUE],
            default => [],
        };
    }
}
