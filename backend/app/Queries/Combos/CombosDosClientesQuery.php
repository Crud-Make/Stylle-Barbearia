<?php

declare(strict_types=1);

namespace App\Queries\Combos;

use App\Data\Combos\ComboDoClienteData;
use App\Models\Assinatura;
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
            ->selectRaw('s.id, s.cliente_id, s.inicio, s.sobrancelha_atendimento_id, p.nome as plano, p.quantidade_usos as total, s.valor_pago, p.tipo')
            ->selectRaw('(select count(*) from assinatura_usos u where u.assinatura_id = s.id) as usados')
            ->selectRaw("(select string_agg(ps.servico_id::text, ',') from plano_servicos ps where ps.plano_id = p.id) as servico_ids")
            ->orderBy('s.inicio')
            ->get();

        $combos = [];

        foreach ($linhas as $linha) {
            $combo = self::combo($linha);

            if ($combo->restam > 0 && ! isset($combos[Coluna::texto($linha->cliente_id)])) {
                $combos[Coluna::texto($linha->cliente_id)] = $combo;
            }
        }

        return $combos;
    }

    /**
     * O plano do cliente com o saldo de atendimentos e quanto vale cada um (o que ele pagou ÷ os
     * atendimentos do plano).
     */
    private static function combo(stdClass $linha): ComboDoClienteData
    {
        $ids = Coluna::textoOuNulo($linha->servico_ids);
        $total = Coluna::inteiro($linha->total);
        $valor = (new Assinatura(['valor_pago' => Coluna::texto($linha->valor_pago)]))->valorPorAtendimento($total);

        return new ComboDoClienteData(
            assinaturaId: Coluna::texto($linha->id),
            plano: Coluna::texto($linha->plano),
            restam: $total - Coluna::inteiro($linha->usados),
            total: $total,
            servicoIds: $ids === null ? [] : explode(',', $ids),
            sobrancelhaDisponivel: $linha->tipo !== 'mensal' && $linha->sobrancelha_atendimento_id === null,
            mensal: $linha->tipo === 'mensal',
            valorPorUsoCentavos: Dinheiro::centavos($valor),
        );
    }
}
