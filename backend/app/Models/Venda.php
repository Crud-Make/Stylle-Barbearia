<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FormaPagamento;
use Carbon\CarbonImmutable;
use Database\Factories\VendaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Venda de produto: com vendedor na revenda, sem vendedor no expositor.
 *
 * @property string $id
 * @property string $produto_id
 * @property string|null $vendedor_id
 * @property string|null $cliente_id
 * @property CarbonImmutable $data
 * @property int $quantidade
 * @property string $valor_total
 * @property string $comissao_valor
 * @property FormaPagamento|null $forma_pagamento
 * @property string|null $observacao
 * @property CarbonImmutable|null $criado_em
 * @property string|null $carrinho_id
 */
#[Table('vendas')]
#[Fillable(['produto_id', 'vendedor_id', 'cliente_id', 'data', 'quantidade', 'valor_total', 'comissao_valor', 'forma_pagamento', 'observacao', 'carrinho_id'])]
class Venda extends Model
{
    /** @use HasFactory<VendaFactory> */
    use HasFactory, HasUuids;

    public const CREATED_AT = 'criado_em';

    /** A tabela só registra a criação. */
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'date',
            'valor_total' => 'decimal:2',
            'comissao_valor' => 'decimal:2',
            'forma_pagamento' => FormaPagamento::class,
        ];
    }

    /**
     * @return BelongsTo<Produto, $this>
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'vendedor_id');
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
