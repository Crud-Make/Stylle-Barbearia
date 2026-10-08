<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TipoPlano;
use App\Support\Dinheiro;
use Database\Factories\PlanoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Plano de assinatura: quantidade de usos dentro da validade. Combo (um saldo só) ou mensal (saldo por
 * serviço, na quantidade do pivot plano_servicos).
 *
 * @property string $id
 * @property string $nome
 * @property string $preco
 * @property int $quantidade_usos
 * @property int|null $validade_dias
 * @property bool $ativo
 * @property TipoPlano $tipo
 */
#[Table('planos', timestamps: false)]
#[Fillable(['nome', 'preco', 'quantidade_usos', 'validade_dias', 'ativo', 'tipo'])]
class Plano extends Model
{
    /** @use HasFactory<PlanoFactory> */
    use HasFactory, HasUuids;

    /** Sem tipo, é combo, como o default da coluna. */
    protected $attributes = ['tipo' => 'combo'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'ativo' => 'boolean',
            'tipo' => TipoPlano::class,
        ];
    }

    /**
     * Combos à venda: ativos, do mais barato ao mais caro, com os serviços que cobrem.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function aVenda(Builder $query): void
    {
        $query->with('servicos:id,nome')->where('ativo', true)->orderBy('preco')->orderBy('nome');
    }

    /**
     * @return BelongsToMany<Servico, $this>
     */
    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(Servico::class, 'plano_servicos')->withPivot('quantidade');
    }

    /**
     * Quanto vale cada uso do plano: o valor pago pela assinatura dividido pelos usos (Combo Master
     * R$ 100 ÷ 4 = R$ 25). Conta o que o cliente pagou, não o preço de hoje: mudar o preço do plano não
     * muda o valor dos usos de quem já comprou.
     */
    public function valorPorUso(string $valorPago): string
    {
        return Dinheiro::decimal(intdiv(Dinheiro::centavos($valorPago) + intdiv($this->quantidade_usos, 2), $this->quantidade_usos));
    }

    public function ehMensal(): bool
    {
        return $this->tipo === TipoPlano::Mensal;
    }

    /**
     * @return HasMany<Assinatura, $this>
     */
    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }
}
