<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CategoriaServico;
use Database\Factories\ServicoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Serviço do catálogo, com preço de tabela e duração.
 *
 * @property string $id
 * @property string $nome
 * @property CategoriaServico $categoria
 * @property string $preco
 * @property int $duracao_min
 * @property bool $ativo
 */
#[Table('servicos', timestamps: false)]
#[Fillable(['nome', 'categoria', 'preco', 'duracao_min', 'ativo'])]
class Servico extends Model
{
    /** @use HasFactory<ServicoFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categoria' => CategoriaServico::class,
            'preco' => 'decimal:2',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Ordem da tela de cadastro: ativos primeiro, depois por nome.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function paraListagem(Builder $query): void
    {
        $query->orderByDesc('ativo')->orderBy('nome');
    }

    /**
     * @return BelongsToMany<Plano, $this>
     */
    public function planos(): BelongsToMany
    {
        return $this->belongsToMany(Plano::class, 'plano_servicos');
    }

    /**
     * @return BelongsToMany<Atendimento, $this>
     */
    public function atendimentos(): BelongsToMany
    {
        return $this->belongsToMany(Atendimento::class, 'atendimento_servicos')->withPivot('preco');
    }
}
