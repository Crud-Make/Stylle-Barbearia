<?php

declare(strict_types=1);

namespace App\Http\Controllers\Barbeiros;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barbeiros\VerMesDosBarbeirosRequest;
use App\Models\Indicacao;
use App\Models\Profissional;
use App\Queries\Agenda\ClientesParaMarcarQuery;
use App\Queries\Cadastros\RankingDosBarbeirosQuery;
use App\Queries\Indicacoes\IndicacoesDoMesQuery;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Ranking do mês (menu "Ranking"): quem mais atendeu, vendeu serviço e produto, faturou, e os clientes que
 * mais indicaram. A equipe toda vê as posições; o valor em R$ passa pela ProfissionalPolicy. Os
 * clientes (para registrar uma indicação) só carregam quando o formulário abre.
 */
class RankingController extends Controller
{
    public function index(VerMesDosBarbeirosRequest $request, RankingDosBarbeirosQuery $ranking, IndicacoesDoMesQuery $indicacoes, ClientesParaMarcarQuery $clientes): Response
    {
        $user = $request->user();

        return Inertia::render('barbeiros/ranking', [
            'ranking' => $ranking->handle($request->mes())->escondendoFaturamento(
                fn (string $id): bool => $user?->can('verFaturamento', [Profissional::class, $id]) === true,
            ),
            'indicacoes' => $indicacoes->handle($request->mes()),
            'podeApagarIndicacao' => $user?->can('deleteAny', Indicacao::class) === true,
            'clientes' => Inertia::optional(fn (): array => $clientes->handle()),
        ]);
    }
}
