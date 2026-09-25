<?php

declare(strict_types=1);

namespace App\Http\Controllers\Barbeiros;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barbeiros\VerMesDosBarbeirosRequest;
use App\Models\Profissional;
use App\Queries\Cadastros\RankingDosBarbeirosQuery;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Ranking do mês (menu "Ranking"): quem mais atendeu, vendeu serviço e faturou. A equipe toda vê as
 * posições; o valor em R$ passa pela ProfissionalPolicy.
 */
class RankingController extends Controller
{
    public function index(VerMesDosBarbeirosRequest $request, RankingDosBarbeirosQuery $ranking): Response
    {
        $user = $request->user();

        return Inertia::render('barbeiros/ranking', [
            'ranking' => $ranking->handle($request->mes())->escondendoFaturamento(
                fn (string $id): bool => $user?->can('verFaturamento', [Profissional::class, $id]) === true,
            ),
        ]);
    }
}
