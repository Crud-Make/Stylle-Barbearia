<?php

declare(strict_types=1);

namespace App\Queries\Financeiro;

use App\Support\Coluna;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Soma dos salários fixos de um mês, em centavos: de quem está ativo, tem salário fixo e já estava
 * na equipe até o último dia do mês. O mês inteiro, sem proporção por dia. Uma consulta, sem gravar
 * nada (a equipe tem poucas linhas).
 */
final class SalariosDoMesQuery
{
    public function handle(CarbonImmutable $mes): int
    {
        $total = DB::table('profissionais')
            ->where('ativo', true)
            ->whereNotNull('salario_fixo')
            ->whereDate('criado_em', '<=', $mes->endOfMonth()->toDateString())
            ->sum('salario_fixo');

        return Dinheiro::centavos(Coluna::texto($total));
    }
}
