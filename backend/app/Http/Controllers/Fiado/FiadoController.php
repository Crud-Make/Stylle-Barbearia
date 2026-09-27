<?php

declare(strict_types=1);

namespace App\Http\Controllers\Fiado;

use App\Http\Controllers\Controller;
use App\Models\Caixa;
use App\Queries\Fiado\FiadosQuery;
use App\Support\Hoje;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Fiado (docs/negocio.md, 27/09): quem deve e o que foi recebido no mês. Ver: FiadoPolicy::viewAny
 * na rota. O "Recebi" fica no RecebimentoDeFiadoController.
 */
class FiadoController extends Controller
{
    public function index(Request $request, FiadosQuery $fiados): Response
    {
        $user = $request->user() ?? abort(401);
        $caixaDeHoje = Caixa::doDia(Hoje::data())->first();

        return Inertia::render('fiado/index', [
            'fiados' => $fiados->handle(Hoje::data()),
            // O "Recebi" só aparece com o caixa de hoje aberto: é nele que o dinheiro entra.
            'podeReceber' => $caixaDeHoje !== null && $user->can('lancar', $caixaDeHoje),
        ]);
    }
}
