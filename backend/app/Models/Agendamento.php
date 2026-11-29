<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrigemAgendamento;
use App\Enums\StatusAgendamento;
use Carbon\CarbonImmutable;
use Database\Factories\AgendamentoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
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
 * @property CarbonImmutable|null $reservado_ate
 * @property-read PagamentoDoLink|null $pagamento
 */
#[Table('agendamentos')]
#[Fillable(['profissional_id', 'cliente_id', 'inicio', 'fim', 'status', 'observacao', 'chave_idempotencia', 'origem', 'estilo_de_corte_id', 'reservado_ate'])]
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
            'reservado_ate' => 'datetime',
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

    /**
     * Pix cobrado quando o horário foi marcado pelo link com pagamento.
     *
     * @return HasOne<PagamentoDoLink, $this>
     */
    public function pagamento(): HasOne
    {
        return $this->hasOne(PagamentoDoLink::class);
    }

    /**
     * Horários que ocupam a agenda: marcados, atendidos e os guardados esperando o Pix enquanto a
     * reserva não vence. É a mesma regra da exclusão agendamentos_sem_conflito, menos a reserva
     * vencida, que ExpirarReservasVencidas ainda não limpou.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function ocupandoAgenda(Builder $query): void
    {
        $query->where(fn (Builder $situacao) => $situacao
            ->whereIn('status', [StatusAgendamento::Agendado, StatusAgendamento::Atendido])
            ->orWhere(fn (Builder $reserva) => $reserva
                ->where('status', StatusAgendamento::AguardandoPagamento)
                ->where('reservado_ate', '>', now())));
    }
}
