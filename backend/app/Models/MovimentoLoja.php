<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TipoMovimentoLoja;
use Carbon\CarbonImmutable;
use Database\Factories\MovimentoLojaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Movimento do estoque da loja. A quantidade é sempre positiva; o tipo diz o sentido.
 *
 * @property string $id
 * @property string $produto_id
 * @property TipoMovimentoLoja $tipo
 * @property int $quantidade
 * @property string|null $venda_id
 * @property string|null $motivo
 * @property int|null $registrado_por
 * @property string|null $chave_idempotencia
 * @property CarbonImmutable|null $criado_em
 */
#[Table('movimentos_loja')]
#[Fillable(['produto_id', 'tipo', 'quantidade', 'venda_id', 'motivo', 'registrado_por', 'chave_idempotencia'])]
class MovimentoLoja extends Model
{
    /** @use HasFactory<MovimentoLojaFactory> */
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
            'tipo' => TipoMovimentoLoja::class,
        ];
    }

    /**
     * Os mais recentes primeiro, com o nome do produto e de quem registrou.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function recentes(Builder $query, int $limite): void
    {
        $query->with(['produto:id,nome', 'registradoPor:id,name'])->latest('criado_em')->limit($limite);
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
