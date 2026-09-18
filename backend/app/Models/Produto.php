<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TipoProduto;
use Database\Factories\ProdutoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Produto de revenda (com vendedor) ou do expositor (sem vendedor).
 *
 * @property string $id
 * @property string $nome
 * @property TipoProduto $tipo
 * @property string $preco
 * @property string|null $comissao_percentual
 * @property bool $ativo
 * @property int|null $estoque
 * @property int $estoque_minimo
 */
#[Table('produtos', timestamps: false)]
#[Fillable(['nome', 'tipo', 'preco', 'comissao_percentual', 'ativo', 'estoque', 'estoque_minimo'])]
class Produto extends Model
{
    /** @use HasFactory<ProdutoFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoProduto::class,
            'preco' => 'decimal:2',
            'comissao_percentual' => 'decimal:2',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Bebidas ativas do expositor, por nome.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function doExpositor(Builder $query): void
    {
        $query->where('tipo', TipoProduto::Expositor)->where('ativo', true)->orderBy('nome');
    }

    /**
     * Produtos da loja (revenda) para a tela da loja: ativos primeiro, por nome.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function daLoja(Builder $query): void
    {
        $query->where('tipo', TipoProduto::Revenda)->orderByDesc('ativo')->orderBy('nome');
    }

    /**
     * Produtos da loja que dá para vender agora (ativos), por nome.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function aVendaNaLoja(Builder $query): void
    {
        $query->where('tipo', TipoProduto::Revenda)->where('ativo', true)->orderBy('nome');
    }

    /**
     * @return HasMany<Venda, $this>
     */
    public function vendas(): HasMany
    {
        return $this->hasMany(Venda::class);
    }

    /**
     * @return HasMany<MovimentoLoja, $this>
     */
    public function movimentosLoja(): HasMany
    {
        return $this->hasMany(MovimentoLoja::class);
    }

    /**
     * @return HasMany<MovimentoExpositor, $this>
     */
    public function movimentosExpositor(): HasMany
    {
        return $this->hasMany(MovimentoExpositor::class);
    }
}
