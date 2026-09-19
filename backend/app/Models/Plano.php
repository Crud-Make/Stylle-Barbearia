<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PlanoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Plano de assinatura: quantidade de usos dentro da validade.
 *
 * @property string $id
 * @property string $nome
 * @property string $preco
 * @property int $quantidade_usos
 * @property int|null $validade_dias
 * @property bool $ativo
 */
#[Table('planos', timestamps: false)]
#[Fillable(['nome', 'preco', 'quantidade_usos', 'validade_dias', 'ativo'])]
class Plano extends Model
{
    /** @use HasFactory<PlanoFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Combos à venda: ativos, do mais barato ao mais caro, com os serviços que cobrem.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function aVenda(Builder $query): void
    {
        $query->with('servicos:id,nome')->where('ativo', true)->orderBy('preco')->orderBy('nome');
    }

    /**
     * @return BelongsToMany<Servico, $this>
     */
    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(Servico::class, 'plano_servicos');
    }

    /**
     * @return HasMany<Assinatura, $this>
     */
    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }
}
