<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FormaPagamento;
use Carbon\CarbonImmutable;
use Database\Factories\AtendimentoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Atendimento fechado no caixa, com os serviços feitos e o preço cobrado em cada um.
 *
 * @property string $id
 * @property string|null $agendamento_id
 * @property string $profissional_id
 * @property string|null $cliente_id
 * @property CarbonImmutable $data
 * @property string|null $hora
 * @property string $valor
 * @property string $valor_plano
 * @property FormaPagamento|null $forma_pagamento
 * @property string $caixinha
 * @property string|null $observacao
 * @property CarbonImmutable|null $criado_em
 * @property string|null $chave_idempotencia
 * @property string|null $estilo_de_corte_id
 * @property int|null $alterado_por
 * @property CarbonImmutable|null $alterado_em
 * @property bool $infantil
 */
#[Table('atendimentos')]
#[Fillable(['agendamento_id', 'profissional_id', 'cliente_id', 'data', 'hora', 'valor', 'valor_plano', 'forma_pagamento', 'caixinha', 'observacao', 'chave_idempotencia', 'estilo_de_corte_id', 'alterado_por', 'alterado_em', 'infantil'])]
class Atendimento extends Model
{
    /** @use HasFactory<AtendimentoFactory> */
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
            'valor_plano' => 'decimal:2',
            'forma_pagamento' => FormaPagamento::class,
            'caixinha' => 'decimal:2',
            'alterado_em' => 'datetime',
            'infantil' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Agendamento, $this>
     */
    public function agendamento(): BelongsTo
    {
        return $this->belongsTo(Agendamento::class);
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }

    /**
     * Corte do cardápio feito, quando foi escolhido no lançamento.
     *
     * @return BelongsTo<EstiloDeCorte, $this>
     */
    public function estiloDeCorte(): BelongsTo
    {
        return $this->belongsTo(EstiloDeCorte::class);
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsToMany<Servico, $this>
     */
    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(Servico::class, 'atendimento_servicos')->withPivot('preco');
    }

    /**
     * @return HasOne<AssinaturaUso, $this>
     */
    public function assinaturaUso(): HasOne
    {
        return $this->hasOne(AssinaturaUso::class);
    }

    /**
     * @return HasOne<Fiado, $this>
     */
    public function fiado(): HasOne
    {
        return $this->hasOne(Fiado::class);
    }

    /**
     * Se a canetinha e a lixeira do caixa valem para ele: corte de plano ou de combo e atendimento
     * no fiado (o valor já é dívida do cliente) ficam de fora.
     */
    public function seCorrigeNoCaixa(): bool
    {
        return ! in_array($this->forma_pagamento, [null, FormaPagamento::Fiado], true)
            && ! $this->assinaturaUso()->exists();
    }
}
