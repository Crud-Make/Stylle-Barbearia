<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\HorarioTrabalhoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jornada de um profissional num dia da semana (0 = domingo), com almoço opcional.
 *
 * @property string $id
 * @property string $profissional_id
 * @property int $dia_semana
 * @property string $inicio
 * @property string $fim
 * @property string|null $almoco_inicio
 * @property string|null $almoco_fim
 */
#[Table('horarios_trabalho', timestamps: false)]
#[Fillable(['profissional_id', 'dia_semana', 'inicio', 'fim', 'almoco_inicio', 'almoco_fim'])]
class HorarioTrabalho extends Model
{
    /** @use HasFactory<HorarioTrabalhoFactory> */
    use HasFactory, HasUuids;

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }
}
