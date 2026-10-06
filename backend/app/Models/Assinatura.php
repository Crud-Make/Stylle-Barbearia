<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\Planos\SaldoDoServicoData;
use App\Enums\FormaPagamento;
use App\Support\Coluna;
use Carbon\CarbonImmutable;
use Database\Factories\AssinaturaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Plano (combo) vendido a um cliente. Sem fim, vale até usar todos os cortes; a sobrancelha grátis
 * do combo é usada uma vez (sobrancelha_atendimento_id).
 *
 * @property string $id
 * @property string $plano_id
 * @property string $cliente_id
 * @property string|null $vendedor_id
 * @property CarbonImmutable $inicio
 * @property CarbonImmutable|null $fim
 * @property string $valor_pago
 * @property FormaPagamento|null $forma_pagamento
 * @property string|null $observacao
 * @property CarbonImmutable|null $criado_em
 * @property string|null $chave_idempotencia
 * @property string|null $sobrancelha_atendimento_id
 */
#[Table('assinaturas')]
#[Fillable(['plano_id', 'cliente_id', 'vendedor_id', 'inicio', 'fim', 'valor_pago', 'forma_pagamento', 'observacao', 'chave_idempotencia', 'sobrancelha_atendimento_id'])]
class Assinatura extends Model
{
    /** @use HasFactory<AssinaturaFactory> */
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
            'inicio' => 'date',
            'fim' => 'date',
            'valor_pago' => 'decimal:2',
            'forma_pagamento' => FormaPagamento::class,
        ];
    }

    /**
     * @return BelongsTo<Plano, $this>
     */
    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class);
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsTo<Profissional, $this>
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Profissional::class, 'vendedor_id');
    }

    /**
     * @return HasMany<AssinaturaUso, $this>
     */
    public function usos(): HasMany
    {
        return $this->hasMany(AssinaturaUso::class);
    }

    /**
     * Saldo de cada serviço dos planos mensais destas assinaturas, por nome do serviço. Uma consulta
     * sobre plano_servicos (só os que têm quantidade) e os usos de cada serviço.
     *
     * Índices usados: plano_servicos (pk), assinatura_usos_assinatura_idx.
     *
     * @param  list<string>  $ids
     * @return array<string, list<SaldoDoServicoData>>
     */
    public static function saldosPorServico(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $linhas = DB::table('assinaturas as s')
            ->join('plano_servicos as ps', 'ps.plano_id', '=', 's.plano_id')
            ->join('servicos as sv', 'sv.id', '=', 'ps.servico_id')
            ->whereIn('s.id', $ids)
            ->whereNotNull('ps.quantidade')
            ->selectRaw('s.id as assinatura_id, ps.servico_id, sv.nome, ps.quantidade')
            ->selectRaw('(select count(*) from assinatura_usos u where u.assinatura_id = s.id and u.servico_id = ps.servico_id) as usados')
            ->orderBy('sv.nome')
            ->get();

        $saldos = [];

        foreach ($linhas as $linha) {
            $total = Coluna::inteiro($linha->quantidade);
            $saldos[Coluna::texto($linha->assinatura_id)][] = new SaldoDoServicoData(
                servicoId: Coluna::texto($linha->servico_id),
                servico: Coluna::texto($linha->nome),
                restam: max(0, $total - Coluna::inteiro($linha->usados)),
                total: $total,
            );
        }

        return $saldos;
    }
}
