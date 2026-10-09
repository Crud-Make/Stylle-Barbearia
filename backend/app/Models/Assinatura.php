<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FormaPagamento;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Database\Factories\AssinaturaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Plano (combo) vendido a um cliente. Sem fim, vale até usar todos os cortes; a sobrancelha grátis
 * do combo é usada uma vez (sobrancelha_atendimento_id).
 *
 * @property string $id
 * @property string $plano_id
 * @property string $cliente_id
 * @property string|null $vendedor_id
 * @property CarbonImmutable $inicio
 * @property CarbonImmutable|null $fim
 * @property string $valor_pago
 * @property FormaPagamento|null $forma_pagamento
 * @property string|null $observacao
 * @property CarbonImmutable|null $criado_em
 * @property string|null $chave_idempotencia
 * @property string|null $sobrancelha_atendimento_id
 */
#[Table('assinaturas')]
#[Fillable(['plano_id', 'cliente_id', 'vendedor_id', 'inicio', 'fim', 'valor_pago', 'forma_pagamento', 'observacao', 'chave_idempotencia', 'sobrancelha_atendimento_id'])]
class Assinatura extends Model
{
    /** @use HasFactory<AssinaturaFactory> */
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
            'inicio' => 'date',
            'fim' => 'date',
            'valor_pago' => 'decimal:2',
            'forma_pagamento' => FormaPagamento::class,
        ];
    }

    /**
     * @return BelongsTo<Plano, $this>
     */
    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class);
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'vendedor_id');
    }

    /**
     * @return HasMany<AssinaturaUso, $this>
     */
    public function usos(): HasMany
    {
        return $this->hasMany(AssinaturaUso::class);
    }

    /**
     * Quanto vale cada atendimento deste plano: o que o cliente pagou ÷ os atendimentos do plano
     * (Plano Master R$ 200 ÷ 4 = R$ 50). Sai da própria assinatura, não do preço atual do plano.
     */
    public function valorPorAtendimento(int $atendimentos): string
    {
        return $atendimentos <= 0 ? '0.00' : Dinheiro::decimal(intdiv(Dinheiro::centavos($this->valor_pago) + intdiv($atendimentos, 2), $atendimentos));
    }
}
