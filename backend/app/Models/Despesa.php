<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\DespesaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Gasto da barbearia ou, com profissional, de um integrante da equipe.
 *
 * @property string $id
 * @property string|null $profissional_id
 * @property CarbonImmutable $data
 * @property string $valor
 * @property string|null $descricao
 * @property bool $descontar_da_comissao
 * @property CarbonImmutable|null $criado_em
 */
#[Table('despesas')]
#[Fillable(['profissional_id', 'data', 'valor', 'descricao', 'descontar_da_comissao'])]
class Despesa extends Model
{
    /** @use HasFactory<DespesaFactory> */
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
            'data' => 'date',
            'valor' => 'decimal:2',
            'descontar_da_comissao' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }
}
