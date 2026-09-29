<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\SalvarProfissional;
use App\Data\ProfissionalData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\SalvarProfissionalRequest;
use App\Models\Profissional;
use App\Queries\Cadastros\JornadaDoProfissionalQuery;
use App\Queries\Cadastros\PedidosDeAcessoQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Equipe e regras de comissão de serviço. A permissão vem da ProfissionalPolicy.
 */
class ProfissionalController extends Controller
{
    public function index(Request $request, PedidosDeAcessoQuery $pedidosDeAcesso): Response
    {
        $profissionais = Profissional::paraListagem()->get();
        $podeGerenciar = $request->user()?->can('create', Profissional::class) === true;

        return Inertia::render('cadastros/profissionais/index', [
            // O salário fixo de cada um só vai para o dono.
            'profissionais' => $profissionais->map(fn (Profissional $profissional): ProfissionalData => $podeGerenciar
                ? ProfissionalData::fromModel($profissional)
                : ProfissionalData::fromModel($profissional)->semSalario())->values()->all(),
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
