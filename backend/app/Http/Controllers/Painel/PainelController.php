<?php

declare(strict_types=1);

namespace App\Http\Controllers\Painel;

use App\Data\Painel\FiltroDoPainelData;
use App\Http\Controllers\Controller;
use App\Models\Meta;
use App\Models\MovimentoExpositor;
use App\Queries\Expositor\EstoqueBaixoDoExpositorQuery;
use App\Queries\Painel\GraficosDoPainelQuery;
use App\Queries\Painel\ResumoDoDiaQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Painel do dia (rota "dashboard"): autoriza, pede o resumo à Query e renderiza por papel. Conta que
 * ainda não foi ligada a ninguém da equipe vai para a tela de espera, em vez de dar 403.
 */
class PainelController extends Controller
{
    public function __invoke(Request $request, ResumoDoDiaQuery $resumoDoDia, GraficosDoPainelQuery $graficosDoPainel, EstoqueBaixoDoExpositorQuery $estoqueBaixo): Response|RedirectResponse
    {
        $user = $request->user() ?? abort(401);

        $papel = $user->papel();

        if ($papel === null) {
            return to_route('acesso.aguardando');
        }

        Gate::authorize('ver-painel');

        $filtro = FiltroDoPainelData::doUsuario($user, $request->string('data')->value() ?: null);
        $resumo = $resumoDoDia->handle($filtro);

        return Inertia::render('painel/index', [
            'data' => $filtro->data->toDateString(),
            'resumo' => $resumo->paraPapel($papel),
            // Fora do polling da tela, que pede só 'resumo' de minuto em minuto.
            'graficos' => $graficosDoPainel->handle($filtro)->paraPapel($papel),
            // O lápis da meta, no cartão de cada barbeiro e no da barbearia: só o dono.
            'podeEditarMeta' => $user->can('salvar', Meta::class),
            // Aviso de reposição do expositor: só para quem repõe (dono e atendente).
            'expositor' => $user->can('repor', MovimentoExpositor::class) ? $estoqueBaixo->handle() : null,
        ]);
    }
}
