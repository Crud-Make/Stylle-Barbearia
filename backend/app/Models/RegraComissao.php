<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Periodo;
use Database\Factories\RegraComissaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Regra de comissão de serviço de um profissional; a chave é o próprio profissional.
 *
 * @property string $profissional_id
 * @property Periodo $periodo
 */
#[Table('regras_comissao', key: 'profissional_id', keyType: 'string', incrementing: false, timestamps: false)]
#[Fillable(['profissional_id', 'periodo'])]
class RegraComissao extends Model
{
    /** @use HasFactory<RegraComissaoFactory> */
    use HasFactory;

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

    /**
     * @return HasMany<RegraComissaoFaixa, $this>
     */
    public function faixas(): HasMany
    {
        return $this->hasMany(RegraComissaoFaixa::class, 'profissional_id', 'profissional_id');
    }
}
