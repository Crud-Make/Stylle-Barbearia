<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\MesDoBarbeiroData;
use App\Data\ProfissionalData;
use App\Models\Profissional;
use Carbon\CarbonImmutable;

/**
 * O mês de um barbeiro numa leitura só (a tela dele, no sistema e no app instalado), juntando as
 * consultas: cortes e clientes, produtos vendidos, próximos horários e cortes feitos. Sai com o faturado; quem chama esconde o valor de quem
 * não pode ver (ProfissionalPolicy::verFaturamento).
 */
final readonly class MesDoBarbeiroQuery
{
    public function __construct(
        private CortesDoBarbeiroQuery $cortes,
        private ProdutosVendidosQuery $produtosVendidos,
        private ProximosHorariosQuery $proximos,
        private CortesFeitosQuery $cortesFeitos,
    ) {}

    public function handle(Profissional $profissional, CarbonImmutable $mes): MesDoBarbeiroData
    {
        return new MesDoBarbeiroData(
            profissional: ProfissionalData::fromModel($profissional)->semSalario(),
            cortes: $this->cortes->handle($profissional, $mes),
            produtosVendidos: $this->produtosVendidos->handle($profissional, $mes),
            proximos: $this->proximos->handle($profissional),
            cortesFeitos: $this->cortesFeitos->handle($profissional, $mes),
        );
    }
}
