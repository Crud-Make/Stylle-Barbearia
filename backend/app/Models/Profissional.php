<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Papel;
use Carbon\CarbonImmutable;
use Database\Factories\ProfissionalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Integrante da equipe: dono, atendente ou barbeiro. O login, quando há, fica em users.
 *
 * @property string $id
 * @property string $nome
 * @property Papel $papel
 * @property bool $faz_atendimento
 * @property int|null $nivel
 * @property bool $ativo
 * @property int|null $user_id
 * @property string|null $foto_path
 * @property string|null $salario_fixo
 * @property CarbonImmutable|null $criado_em
 */
#[Table('profissionais')]
#[Fillable(['nome', 'papel', 'faz_atendimento', 'nivel', 'ativo', 'user_id', 'foto_path', 'salario_fixo'])]
class Profissional extends Model
{
    /** @use HasFactory<ProfissionalFactory> */
    use HasFactory, HasUuids;

    public const CREATED_AT = 'criado_em';

    /** A tabela só registra a criação. */
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'papel' => Papel::class,
            'faz_atendimento' => 'boolean',
            'ativo' => 'boolean',
            'salario_fixo' => 'decimal:2',
        ];
    }

    /**
     * Tela da equipe: ativos primeiro, por nome, com a regra de comissão, as faixas e o e-mail do login
     * já carregados.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function paraListagem(Builder $query): void
    {
        $query->with(['regraComissao.faixas', 'user:id,email'])->orderByDesc('ativo')->orderBy('nome');
    }

    /**
     * Quem pode receber uma conta na liberação de acesso: ativos, ainda sem login, por nome.
     *
     * Índice usado: profissionais (user_id) unique; a lista é da equipe, poucas linhas.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function semConta(Builder $query): void
    {
        $query->select(['id', 'nome', 'papel'])->where('ativo', true)->whereNull('user_id')->orderBy('nome');
    }

    /**
     * Escolha de quem recebe um vale no caixa: só ativos, por nome, com id e nome.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function paraVale(Builder $query): void
    {
        $query->select(['id', 'nome'])->where('ativo', true)->orderBy('nome');
    }

    /**
     * Quem entra sem senha no app do barbeiro: ativos, com login, por nome (o dono também; no app
     * ele só vê as telas e troca fotos, SoMeuPainelNaAreaDoBarbeiro).
     *
     * Índice usado: profissionais (user_id) unique; a lista é da equipe, poucas linhas.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function entramSemSenha(Builder $query): void
    {
        $query->where('ativo', true)->whereNotNull('user_id')->orderBy('nome');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<HorarioTrabalho, $this>
     */
    public function horariosTrabalho(): HasMany
    {
        return $this->hasMany(HorarioTrabalho::class);
    }

    /**
     * @return HasOne<RegraComissao, $this>
     */
    public function regraComissao(): HasOne
    {
        return $this->hasOne(RegraComissao::class);
    }

    /**
     * @return HasMany<Meta, $this>
     */
    public function metas(): HasMany
    {
        return $this->hasMany(Meta::class);
    }

    /**
     * @return HasMany<RegraBonus, $this>
     */
    public function regrasBonus(): HasMany
    {
        return $this->hasMany(RegraBonus::class);
    }

    /**
     * @return HasMany<Agendamento, $this>
     */
    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    /**
     * @return HasMany<BloqueioAgenda, $this>
     */
    public function bloqueiosAgenda(): HasMany
    {
        return $this->hasMany(BloqueioAgenda::class);
    }

    /**
     * @return HasMany<Atendimento, $this>
     */
    public function atendimentos(): HasMany
    {
        return $this->hasMany(Atendimento::class);
    }

    /**
     * @return HasMany<Venda, $this>
     */
    public function vendas(): HasMany
    {
        return $this->hasMany(Venda::class, 'vendedor_id');
    }

    /**
     * @return HasMany<Assinatura, $this>
     */
    public function assinaturasVendidas(): HasMany
    {
        return $this->hasMany(Assinatura::class, 'vendedor_id');
    }

    /**
     * @return HasMany<Despesa, $this>
     */
    public function despesas(): HasMany
    {
        return $this->hasMany(Despesa::class);
    }

    /**
     * @return HasMany<Avaliacao, $this>
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'atendente_id');
    }
}
