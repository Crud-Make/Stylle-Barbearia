<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\IndicacaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Um cliente trouxe outra pessoa para a barbearia. Vale 10 pontos no ranking de indicação.
 *
 * @property string $id
 * @property string $cliente_id
 * @property string $indicado_nome
 * @property CarbonImmutable $data
 * @property int|null $registrado_por
 * @property string $chave_idempotencia
 * @property CarbonImmutable|null $criado_em
 * @property-read Cliente $cliente Quem indicou (cliente_id é obrigatório).
 */
#[Table('indicacoes')]
#[Fillable(['cliente_id', 'indicado_nome', 'data', 'registrado_por', 'chave_idempotencia'])]
class Indicacao extends Model
{
    /** @use HasFactory<IndicacaoFactory> */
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
        ];
    }

    /**
     * Quem indicou.
     *
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
