<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CategoriaDeCorte;
use Carbon\CarbonImmutable;
use Database\Factories\EstiloDeCorteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Estilo do cardápio de cortes: foto de referência, descrição e o serviço que ele cobra.
 *
 * @property string $id
 * @property string $nome
 * @property string|null $descricao
 * @property CategoriaDeCorte $categoria
 * @property string $servico_id
 * @property string|null $foto_path
 * @property bool $ativo
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Servico $servico
 */
#[Table('estilos_de_corte')]
#[Fillable(['nome', 'descricao', 'categoria', 'servico_id', 'foto_path', 'ativo'])]
class EstiloDeCorte extends Model
{
    /** @use HasFactory<EstiloDeCorteFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categoria' => CategoriaDeCorte::class,
            'ativo' => 'boolean',
        ];
    }

    /**
     * Ordem da vitrine: ativos primeiro, por categoria e nome, com o serviço junto.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function paraVitrine(Builder $query, bool $comInativos = false): void
    {
        $query->with('servico:id,nome,preco,duracao_min')
            ->when(! $comInativos, fn (Builder $ativos) => $ativos->where('ativo', true))
            ->orderByDesc('ativo')
            ->orderBy('categoria')
            ->orderBy('nome');
    }

    /**
     * @return BelongsTo<Servico, $this>
     */
    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class);
    }
}
