<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TipoMovimentoExpositor;
use Carbon\CarbonImmutable;
use Database\Factories\MovimentoExpositorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Movimento do estoque do expositor. Entrada e saída guardam quantidade positiva; o ajuste guarda
 * a diferença com sinal.
 *
 * @property string $id
 * @property string $produto_id
 * @property TipoMovimentoExpositor $tipo
 * @property int $quantidade
 * @property string|null $venda_id
 * @property string|null $motivo
 * @property int|null $registrado_por
 * @property string|null $chave_idempotencia
 * @property CarbonImmutable|null $criado_em
 */
#[Table('movimentos_expositor')]
#[Fillable(['produto_id', 'tipo', 'quantidade', 'venda_id', 'motivo', 'registrado_por', 'chave_idempotencia'])]
class MovimentoExpositor extends Model
{
    /** @use HasFactory<MovimentoExpositorFactory> */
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
            'tipo' => TipoMovimentoExpositor::class,
        ];
    }

    /**
     * Os mais recentes primeiro, com o nome da bebida e de quem registrou.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function recentes(Builder $query, int $limite): void
    {
        $query->withAggregate('produto as produto_nome', 'nome')
            ->withAggregate('registradoPor as registrado_por_nome', 'name')
            ->latest('criado_em')
            ->limit($limite);
    }

    /**
     * @return BelongsTo<Produto, $this>
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    /**
     * @return BelongsTo<Venda, $this>
     */
    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
