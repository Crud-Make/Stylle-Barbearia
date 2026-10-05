<?php

declare(strict_types=1);

namespace App\Http\Controllers\MeuPainel;

use App\Http\Controllers\Controller;
use App\Http\Requests\MeuPainel\VerMeuPainelRequest;
use App\Queries\MeuPainel\MeuPainelQuery;
use App\Support\Hoje;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Meu painel (app do barbeiro): a produção, o ganho, a faixa de comissão, a meta, os atendimentos
 * e a agenda de hoje de quem está logado, só leitura (docs/negocio.md, 05/10/2026).
 */
class MeuPainelController extends Controller
{
    public function index(VerMeuPainelRequest $request, MeuPainelQuery $painel): Response
    {
        return Inertia::render('meu/index', [
            'janela' => $request->janela()->value,
            'data' => $request->dia()->toDateString(),
            'hoje' => Hoje::data()->toDateString(),
            'painel' => $painel->handle($request->profissional(), $request->janela(), $request->dia()),
        ]);
    }
}
