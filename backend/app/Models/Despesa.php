<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use Carbon\CarbonImmutable;
use Database\Factories\DespesaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Gasto da barbearia ou, com profissional, de um integrante da equipe. Com caixa, é uma saída
 * de dinheiro registrada no caixa do dia.
 *
 * @property string $id
 * @property string|null $profissional_id
 * @property CarbonImmutable $data
 * @property string $valor
 * @property string|null $descricao
 * @property bool $descontar_da_comissao
 * @property CarbonImmutable|null $criado_em
 * @property CategoriaDespesa $categoria
 * @property FormaPagamento $forma_pagamento
 * @property string|null $caixa_id
 * @property int|null $registrado_por
 * @property string|null $chave_idempotencia
 */
#[Table('despesas')]
#[Fillable(['profissional_id', 'data', 'valor', 'descricao', 'descontar_da_comissao', 'categoria', 'forma_pagamento', 'caixa_id', 'registrado_por', 'chave_idempotencia'])]
class Despesa extends Model
{
    /** @use HasFactory<DespesaFactory> */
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
            'valor' => 'decimal:2',
            'descontar_da_comissao' => 'boolean',
            'categoria' => CategoriaDespesa::class,
            'forma_pagamento' => FormaPagamento::class,
        ];
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }

    /**
     * @return BelongsTo<Caixa, $this>
     */
    public function caixa(): BelongsTo
    {
        return $this->belongsTo(Caixa::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
