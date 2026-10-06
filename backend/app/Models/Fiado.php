<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FormaPagamento;
use Carbon\CarbonImmutable;
use Database\Factories\FiadoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Débito de um cliente e a baixa quando for pago.
 *
 * @property string $id
 * @property string $cliente_id
 * @property string $valor
 * @property CarbonImmutable $data
 * @property string|null $descricao
 * @property CarbonImmutable|null $quitado_em
 * @property FormaPagamento|null $forma_pagamento_quitacao
 * @property string|null $atendimento_id
 * @property int|null $quitado_por
 * @property string|null $chave_idempotencia
 * @property CarbonImmutable|null $criado_em
 */
#[Table('fiados')]
#[Fillable(['cliente_id', 'valor', 'data', 'descricao', 'quitado_em', 'forma_pagamento_quitacao', 'atendimento_id', 'quitado_por', 'chave_idempotencia'])]
class Fiado extends Model
{
    /** @use HasFactory<FiadoFactory> */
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
            'valor' => 'decimal:2',
            'data' => 'date',
            'quitado_em' => 'date',
            'forma_pagamento_quitacao' => FormaPagamento::class,
        ];
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsTo<Atendimento, $this>
     */
    public function atendimento(): BelongsTo
    {
        return $this->belongsTo(Atendimento::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function quitadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'quitado_por');
    }

    public function estaQuitado(): bool
    {
        return $this->quitado_em !== null;
    }
}
