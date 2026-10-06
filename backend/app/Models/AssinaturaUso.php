<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\AssinaturaUsoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Um corte usado de uma assinatura, ligado ao atendimento quando houver.
 *
 * @property string $id
 * @property string $assinatura_id
 * @property CarbonImmutable $data
 * @property string|null $atendimento_id
 * @property string|null $servico_id
 */
#[Table('assinatura_usos', timestamps: false)]
#[Fillable(['assinatura_id', 'data', 'atendimento_id', 'servico_id'])]
class AssinaturaUso extends Model
{
    /** @use HasFactory<AssinaturaUsoFactory> */
    use HasFactory, HasUuids;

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
     * @return BelongsTo<Assinatura, $this>
     */
    public function assinatura(): BelongsTo
    {
        return $this->belongsTo(Assinatura::class);
    }

    /**
     * @return BelongsTo<Atendimento, $this>
     */
    public function atendimento(): BelongsTo
    {
        return $this->belongsTo(Atendimento::class);
    }
}
