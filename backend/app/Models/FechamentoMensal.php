<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\FechamentoMensalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Fechamento do mês no Financeiro: os totais do mês gravados quando o dono fecha.
 *
 * @property string $id
 * @property CarbonImmutable $mes
 * @property int $atendimentos
 * @property string $servicos
 * @property string $caixinha
 * @property string $vendas
 * @property string $entradas_pix
 * @property string $entradas_dinheiro
 * @property string $entradas_cartao
 * @property string $comissoes
 * @property string $saidas
 * @property string $lucro
 * @property string|null $observacao
 * @property int $fechado_por
 * @property CarbonImmutable $fechado_em
 */
#[Table('fechamentos_mensais', timestamps: false)]
#[Fillable(['mes', 'atendimentos', 'servicos', 'caixinha', 'vendas', 'entradas_pix', 'entradas_dinheiro', 'entradas_cartao', 'comissoes', 'saidas', 'lucro', 'observacao', 'fechado_por', 'fechado_em'])]
class FechamentoMensal extends Model
{
    /** @use HasFactory<FechamentoMensalFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mes' => 'date',
            'atendimentos' => 'integer',
            'servicos' => 'decimal:2',
            'caixinha' => 'decimal:2',
            'vendas' => 'decimal:2',
            'entradas_pix' => 'decimal:2',
            'entradas_dinheiro' => 'decimal:2',
            'entradas_cartao' => 'decimal:2',
            'comissoes' => 'decimal:2',
            'saidas' => 'decimal:2',
            'lucro' => 'decimal:2',
            'fechado_em' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function fechadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fechado_por');
    }
}
