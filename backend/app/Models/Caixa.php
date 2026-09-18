<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Database\Factories\CaixaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Caixa de um dia: aberto com o fundo de troco e fechado com o dinheiro contado.
 *
 * @property string $id
 * @property CarbonImmutable $data
 * @property string $valor_abertura
 * @property int $aberto_por
 * @property CarbonImmutable $aberto_em
 * @property string|null $valor_contado
 * @property string|null $observacao_fechamento
 * @property int|null $fechado_por
 * @property CarbonImmutable|null $fechado_em
 */
#[Table('caixas', timestamps: false)]
#[Fillable(['data', 'valor_abertura', 'aberto_por', 'aberto_em', 'valor_contado', 'observacao_fechamento', 'fechado_por', 'fechado_em'])]
class Caixa extends Model
{
    /** @use HasFactory<CaixaFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'date',
            'valor_abertura' => 'decimal:2',
            'aberto_em' => 'datetime',
            'valor_contado' => 'decimal:2',
            'fechado_em' => 'datetime',
        ];
    }

    public function estaFechado(): bool
    {
        return $this->fechado_em !== null;
    }

    public function ehDeHoje(): bool
    {
        return $this->data->toDateString() === Hoje::data()->toDateString();
    }

    /**
     * Parâmetros da rota caixa.index para voltar a este caixa: nada para o de hoje, ?data= para o
     * de um dia passado.
     *
     * @return array<string, string>
     */
    public function parametrosDaTela(): array
    {
        return $this->ehDeHoje() ? [] : ['data' => $this->data->toDateString()];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function doDia(Builder $query, CarbonImmutable $dia): void
    {
        $query->whereDate('data', $dia->toDateString());
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function abertoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aberto_por');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function fechadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fechado_por');
    }
}
