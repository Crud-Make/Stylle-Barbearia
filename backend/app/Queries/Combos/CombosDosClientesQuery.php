<?php

declare(strict_types=1);

namespace App\Queries\Combos;

use App\Data\Combos\ComboDoClienteData;
use App\Data\Planos\SaldoDoServicoData;
use App\Models\Assinatura;
use App\Models\Plano;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * O combo ou plano ativo de cada cliente (com saldo e dentro da validade), o mais antigo primeiro
 * quando há mais de um. Uma consulta sobre as assinaturas, os usos e os serviços do plano, e outra
 * para o saldo por serviço dos planos mensais.
 *
 * Índices usados: assinaturas_cliente_idx, assinatura_usos_assinatura_idx, plano_servicos (pk).
 */
final class CombosDosClientesQuery
{
    /**
     * @param  list<string>  $clienteIds
     * @return array<string, ComboDoClienteData>
     */
    public function handle(array $clienteIds): array
    {
        if ($clienteIds === []) {
            return [];
        }

        $linhas = DB::table('assinaturas as s')
            ->join('planos as p', 'p.id', '=', 's.plano_id')
            ->whereIn('s.cliente_id', $clienteIds)
            ->where(fn ($q) => $q->whereNull('s.fim')->orWhere('s.fim', '>=', Hoje::data()->toDateString()))
            ->selectRaw('s.id, s.cliente_id, s.inicio, s.sobrancelha_atendimento_id, p.nome as plano, p.quantidade_usos as total, p.preco, p.tipo')
            ->selectRaw('(select count(*) from assinatura_usos u where u.assinatura_id = s.id) as usados')
            ->selectRaw("(select string_agg(ps.servico_id::text, ',') from plano_servicos ps where ps.plano_id = p.id) as servico_ids")
            ->orderBy('s.inicio')
            ->get();

        $saldos = Assinatura::saldosPorServico(array_values($linhas->filter(fn (stdClass $l): bool => $l->tipo === 'mensal')->map(fn (stdClass $l): string => Coluna::texto($l->id))->all()));
        $combos = [];

        foreach ($linhas as $linha) {
            $combo = self::combo($linha, $saldos[Coluna::texto($linha->id)] ?? null);

            if ($combo->restam > 0 && ! isset($combos[Coluna::texto($linha->cliente_id)])) {
                $combos[Coluna::texto($linha->cliente_id)] = $combo;
            }
        }

        return $combos;
    }

    /**
     * @param  list<SaldoDoServicoData>|null  $saldos  saldo por serviço, só do plano mensal
     */
    private static function combo(stdClass $linha, ?array $saldos): ComboDoClienteData
    {
        $ids = Coluna::textoOuNulo($linha->servico_ids);
        $valorPorUso = (new Plano(['preco' => Coluna::texto($linha->preco), 'quantidade_usos' => Coluna::inteiro($linha->total)]))->valorPorUso();

        if ($saldos !== null) {
            return new ComboDoClienteData(
                assinaturaId: Coluna::texto($linha->id),
                plano: Coluna::texto($linha->plano),
                restam: array_sum(array_map(fn (SaldoDoServicoData $s): int => $s->restam, $saldos)),
                total: Coluna::inteiro($linha->total),
                servicoIds: array_values(array_map(fn (SaldoDoServicoData $s): string => (string) $s->servicoId, array_filter($saldos, fn (SaldoDoServicoData $s): bool => $s->restam > 0))),
                sobrancelhaDisponivel: false,
                mensal: true,
                saldos: $saldos,
                valorPorUsoCentavos: Dinheiro::centavos($valorPorUso),
            );
        }

        return new ComboDoClienteData(
            assinaturaId: Coluna::texto($linha->id),
            plano: Coluna::texto($linha->plano),
            restam: Coluna::inteiro($linha->total) - Coluna::inteiro($linha->usados),
            total: Coluna::inteiro($linha->total),
            servicoIds: $ids === null ? [] : explode(',', $ids),
            sobrancelhaDisponivel: $linha->sobrancelha_atendimento_id === null,
            valorPorUsoCentavos: Dinheiro::centavos($valorPorUso),
        );
    }
}
