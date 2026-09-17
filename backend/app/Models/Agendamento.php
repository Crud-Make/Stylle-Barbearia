<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrigemAgendamento;
use App\Enums\StatusAgendamento;
use Carbon\CarbonImmutable;
use Database\Factories\AgendamentoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Horário marcado na agenda de um profissional.
 *
 * @property string $id
 * @property string $profissional_id
 * @property string|null $cliente_id
 * @property CarbonImmutable $inicio
 * @property CarbonImmutable $fim
 * @property StatusAgendamento $status
 * @property OrigemAgendamento $origem
 * @property string|null $observacao
 * @property string|null $chave_idempotencia
 * @property string|null $estilo_de_corte_id
 * @property CarbonImmutable|null $criado_em
 */
#[Table('agendamentos')]
#[Fillable(['profissional_id', 'cliente_id', 'inicio', 'fim', 'status', 'observacao', 'chave_idempotencia', 'origem', 'estilo_de_corte_id'])]
class Agendamento extends Model
{
    /** @use HasFactory<AgendamentoFactory> */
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
            'inicio' => 'datetime',
            'fim' => 'datetime',
            'status' => StatusAgendamento::class,
            'origem' => OrigemAgendamento::class,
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
     * Corte do cardápio escolhido pelo cliente.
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
        return $this->belongsToMany(Servico::class, 'agendamento_servicos');
    }

    /**
     * Só horário ainda marcado muda de situação (falta ou cancelamento).
     */
    public function estaMarcado(): bool
    {
        return $this->status === StatusAgendamento::Agendado;
    }

    /**
     * @return HasOne<Atendimento, $this>
     */
    public function atendimento(): HasOne
    {
        return $this->hasOne(Atendimento::class);
    }
}
