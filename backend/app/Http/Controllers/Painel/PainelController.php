<?php

declare(strict_types=1);

namespace App\Http\Controllers\Painel;

use App\Data\Painel\FiltroDoPainelData;
use App\Enums\Papel;
use App\Http\Controllers\Controller;
use App\Models\MovimentoExpositor;
use App\Queries\Expositor\EstoqueBaixoDoExpositorQuery;
use App\Queries\Painel\ResumoDoDiaQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Painel do dia (rota "dashboard"): autoriza, pede o resumo à Query e renderiza por papel.
 */
class PainelController extends Controller
{
    public function __invoke(Request $request, ResumoDoDiaQuery $resumoDoDia, EstoqueBaixoDoExpositorQuery $estoqueBaixo): Response
    {
        Gate::authorize('ver-painel');

        $user = $request->user() ?? abort(401);
        $filtro = FiltroDoPainelData::doUsuario($user, $request->string('data')->value() ?: null);
        $resumo = $resumoDoDia->handle($filtro);

        return Inertia::render('painel/index', [
            'data' => $filtro->data->toDateString(),
            'resumo' => $resumo->paraPapel($user->papel() ?? Papel::Barbeiro),
            // Aviso de reposição do expositor: só para quem repõe (dono e atendente).
            'expositor' => $user->can('repor', MovimentoExpositor::class) ? $estoqueBaixo->handle() : null,
        ]);
    }
}
