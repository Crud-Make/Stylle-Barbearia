<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\AvaliacaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Avaliação coletada por uma atendente.
 *
 * @property string $id
 * @property string $atendente_id
 * @property string|null $cliente_id
 * @property CarbonImmutable $data
 * @property CarbonImmutable|null $criado_em
 */
#[Table('avaliacoes')]
#[Fillable(['atendente_id', 'cliente_id', 'data'])]
class Avaliacao extends Model
{
    /** @use HasFactory<AvaliacaoFactory> */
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
     * @return BelongsTo<Profissional, $this>
     */
    public function atendente(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'atendente_id');
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
