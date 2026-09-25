<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Fidelidade;
use Carbon\CarbonImmutable;
use Database\Factories\ClienteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Cliente da barbearia. Não usa o sistema; o nome não é único.
 *
 * @property string $id
 * @property string $nome
 * @property string|null $telefone
 * @property string|null $observacao
 * @property string|null $aniversario MM-DD (09-22).
 * @property int|null $ano_nascimento
 * @property string|null $cidade
 * @property CarbonImmutable|null $criado_em
 * @property-read int|null $atendimentos_count Só com withCount('atendimentos') (escopo paraListagem).
 * @property-read int|null $atendimentos_no_mes_count Atendimentos do mês corrente (fidelidade), só no escopo paraListagem.
 * @property-read string|null $atendimentos_max_data Data da última visita, só com withMax (escopo paraListagem).
 */
#[Table('clientes')]
#[Fillable(['nome', 'telefone', 'observacao', 'aniversario', 'ano_nascimento', 'cidade'])]
class Cliente extends Model
{
    /** @use HasFactory<ClienteFactory> */
    use HasFactory, HasUuids;

    public const CREATED_AT = 'criado_em';

    /** A tabela só registra a criação. */
    public const UPDATED_AT = null;

    /**
     * Clientes cujo nome contém o termo (sem diferenciar maiúsculas) ou cujo telefone contém os
     * dígitos dele. Termo em branco não filtra.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function buscando(Builder $query, string $termo): void
    {
        $termo = trim($termo);

        if ($termo === '') {
            return;
        }

        $query->where(function (Builder $query) use ($termo): void {
            $query->whereRaw('lower(nome) like ?', ['%'.self::escaparLike(mb_strtolower($termo)).'%']);

            $digitos = preg_replace('/\D/', '', $termo) ?? '';

            if ($digitos !== '') {
                $query->orWhere('telefone', 'like', '%'.$digitos.'%');
            }
        });
    }

    /**
     * Tela de clientes: resultado da busca em ordem alfabética, com quantos atendimentos cada um
     * teve, quantos no mês corrente em São Paulo (fidelidade) e a data do último, tudo em subconsultas
     * por cliente (índice atendimentos_cliente_idx), sem uma consulta por linha.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function paraListagem(Builder $query, string $busca): void
    {
        $query->buscando($busca)
            ->withCount([
                'atendimentos',
                'atendimentos as atendimentos_no_mes_count' => function (Builder $atendimentos): void {
                    $atendimentos->whereBetween('data', Fidelidade::mesCorrente());
                },
            ])
            ->withMax('atendimentos', 'data')
            ->orderBy('nome');
    }

    private static function escaparLike(string $termo): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $termo);
    }

    /**
     * @return HasMany<Agendamento, $this>
     */
    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    /**
     * @return HasMany<Atendimento, $this>
     */
    public function atendimentos(): HasMany
    {
        return $this->hasMany(Atendimento::class);
    }

    /**
     * Pessoas que este cliente trouxe para a barbearia.
     *
     * @return HasMany<Indicacao, $this>
     */
    public function indicacoes(): HasMany
    {
        return $this->hasMany(Indicacao::class);
    }

    /**
     * @return HasMany<Venda, $this>
     */
    public function vendas(): HasMany
    {
        return $this->hasMany(Venda::class);
    }

    /**
     * @return HasMany<Assinatura, $this>
     */
    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    /**
     * @return HasMany<Fiado, $this>
     */
    public function fiados(): HasMany
    {
        return $this->hasMany(Fiado::class);
    }

    /**
     * @return HasMany<Avaliacao, $this>
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class);
    }
}
