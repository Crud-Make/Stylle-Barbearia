<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\SalvarProfissional;
use App\Data\ProfissionalData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\SalvarProfissionalRequest;
use App\Http\Requests\Cadastros\VerProfissionalRequest;
use App\Models\Profissional;
use App\Queries\Cadastros\CortesDoBarbeiroQuery;
use App\Queries\Cadastros\JornadaDoProfissionalQuery;
use App\Queries\Cadastros\PedidosDeAcessoQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Equipe e regras de comissão de serviço; a tela de cada um mostra os clientes atendidos no mês.
 * A permissão vem da ProfissionalPolicy.
 */
class ProfissionalController extends Controller
{
    public function index(Request $request, PedidosDeAcessoQuery $pedidosDeAcesso): Response
    {
        $profissionais = Profissional::paraListagem()->get();
        $podeGerenciar = $request->user()?->can('create', Profissional::class) === true;

        return Inertia::render('cadastros/profissionais/index', [
            'profissionais' => ProfissionalData::collect($profissionais),
            'podeGerenciar' => $podeGerenciar,
            // Pedidos de acesso: só o dono libera, então só ele recebe.
            'acesso' => $podeGerenciar ? $pedidosDeAcesso->handle() : null,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('cadastros/profissionais/form', ['profissional' => null, 'jornada' => null]);
    }

    public function store(SalvarProfissionalRequest $request, SalvarProfissional $salvarProfissional): RedirectResponse
    {
        $salvarProfissional->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profissional cadastrado.']);

        return to_route('profissionais.index');
    }

    public function show(VerProfissionalRequest $request, Profissional $profissional, CortesDoBarbeiroQuery $cortes): Response
    {
        return Inertia::render('cadastros/profissionais/show', [
            'profissional' => ProfissionalData::fromModel($profissional),
            'cortes' => $cortes->handle($profissional, $request->mes()),
        ]);
    }

    public function edit(Profissional $profissional, JornadaDoProfissionalQuery $jornada): Response
    {
        return Inertia::render('cadastros/profissionais/form', [
            'profissional' => ProfissionalData::fromModel($profissional),
            'jornada' => $jornada->handle($profissional),
        ]);
    }

    public function update(SalvarProfissionalRequest $request, Profissional $profissional, SalvarProfissional $salvarProfissional): RedirectResponse
    {
        $salvarProfissional->handle($request->toData(), $profissional);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profissional atualizado.']);

        return to_route('profissionais.index');
    }
}
