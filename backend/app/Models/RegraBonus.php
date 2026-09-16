<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Periodo;
use Database\Factories\RegraBonusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Bônus em dinheiro ao bater um pacote de metas no período.
 *
 * @property string $id
 * @property string $profissional_id
 * @property Periodo $periodo
 * @property string $valor
 * @property int $min_atendimentos
 * @property int $min_produtos
 * @property int $min_combos
 * @property int $min_extras
 * @property bool $ativo
 */
#[Table('regras_bonus', timestamps: false)]
#[Fillable(['profissional_id', 'periodo', 'valor', 'min_atendimentos', 'min_produtos', 'min_combos', 'min_extras', 'ativo'])]
class RegraBonus extends Model
{
    /** @use HasFactory<RegraBonusFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'periodo' => Periodo::class,
            'valor' => 'decimal:2',
            'ativo' => 'boolean',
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
