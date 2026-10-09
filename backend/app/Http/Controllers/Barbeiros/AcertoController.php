<?php

declare(strict_types=1);

namespace App\Http\Controllers\Barbeiros;

use App\Data\Financeiro\AcertoDoBarbeiroData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Barbeiros\VerMesDosBarbeirosRequest;
use App\Models\Profissional;
use App\Queries\Financeiro\AcertoDosBarbeirosQuery;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Aba Financeiro dos Barbeiros (no sistema e no app do barbeiro): o acerto do mês de cada um, o mesmo
 * do topo do Financeiro. Cada um vê o próprio e o dono vê todos (ProfissionalPolicy::verFaturamento).
 */
class AcertoController extends Controller
{
    public function index(VerMesDosBarbeirosRequest $request, AcertoDosBarbeirosQuery $acertos): Response
    {
        $user = $request->user();
        $visiveis = array_filter(
            $acertos->handle($request->mes()),
            fn (AcertoDoBarbeiroData $acerto): bool => $user?->can('verFaturamento', [Profissional::class, $acerto->id]) === true,
        );

        return Inertia::render('barbeiros/financeiro', [
            'mes' => $request->mes()->format('Y-m'),
            'acertos' => array_values($visiveis),
        ]);
    }
}
