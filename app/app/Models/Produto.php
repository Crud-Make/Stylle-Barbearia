<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TipoProduto;
use Database\Factories\ProdutoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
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
 */
#[Table('produtos', timestamps: false)]
#[Fillable(['nome', 'tipo', 'preco', 'comissao_percentual', 'ativo'])]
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
     * @return HasMany<Venda, $this>
     */
    public function vendas(): HasMany
    {
        return $this->hasMany(Venda::class);
    }
}
