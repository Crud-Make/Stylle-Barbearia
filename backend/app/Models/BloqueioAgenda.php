<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\BloqueioAgendaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Intervalo em que o profissional não aceita agendamento.
 *
 * @property string $id
 * @property string $profissional_id
 * @property CarbonImmutable $inicio
 * @property CarbonImmutable $fim
 * @property string|null $motivo
 */
#[Table('bloqueios_agenda', timestamps: false)]
#[Fillable(['profissional_id', 'inicio', 'fim', 'motivo'])]
class BloqueioAgenda extends Model
{
    /** @use HasFactory<BloqueioAgendaFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fim' => 'datetime',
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
