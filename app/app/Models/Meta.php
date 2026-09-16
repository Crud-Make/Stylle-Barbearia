<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Periodo;
use Database\Factories\MetaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Meta de atendimentos de um profissional ou, sem profissional, da barbearia inteira.
 *
 * @property string $id
 * @property string|null $profissional_id
 * @property Periodo $periodo
 * @property int $atendimentos
 */
#[Table('metas', timestamps: false)]
#[Fillable(['profissional_id', 'periodo', 'atendimentos'])]
class Meta extends Model
{
    /** @use HasFactory<MetaFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'periodo' => Periodo::class,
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
