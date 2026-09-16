<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RegraComissaoFaixaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Faixa escalonada de uma regra de comissão: vale a partir de um total de atendimentos no período.
 *
 * A chave primária no banco é composta (profissional_id, a_partir_de), que o Eloquent não modela.
 * O Model declara profissional_id como chave e completa a condição de update/delete com a_partir_de.
 *
 * @property string $profissional_id
 * @property int $a_partir_de
 * @property string $percentual
 */
#[Table('regras_comissao_faixas', key: 'profissional_id', keyType: 'string', incrementing: false, timestamps: false)]
#[Fillable(['profissional_id', 'a_partir_de', 'percentual'])]
class RegraComissaoFaixa extends Model
{
    /** @use HasFactory<RegraComissaoFaixaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'percentual' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<RegraComissao, $this>
     */
    public function regraComissao(): BelongsTo
    {
        return $this->belongsTo(RegraComissao::class, 'profissional_id', 'profissional_id');
    }

    /**
     * Restringe update e delete à faixa exata, e não a todas as faixas do profissional.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    protected function setKeysForSaveQuery($query): Builder
    {
        // Um where por instrução, e não encadeados: assim o test:mutate consegue remover cada um.
        $query->where($this->getKeyName(), '=', $this->getKeyForSaveQuery());
        $query->where('a_partir_de', '=', $this->getOriginal('a_partir_de', $this->a_partir_de));

        return $query;
    }
}
