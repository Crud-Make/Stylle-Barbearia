<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\SalvarServico;
use App\Data\ServicoData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\SalvarServicoRequest;
use App\Models\Servico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Catálogo de serviços. A permissão de cada rota vem da ServicoPolicy (middleware can nas rotas
 * de leitura, authorize() do Form Request nas de escrita).
 */
class ServicoController extends Controller
{
    public function index(Request $request): Response
    {
        $servicos = Servico::query()->orderByDesc('ativo')->orderBy('nome')->get();

        return Inertia::render('cadastros/servicos/index', [
            'servicos' => ServicoData::collect($servicos),
            'podeGerenciar' => $request->user()?->can('create', Servico::class) === true,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('cadastros/servicos/form', ['servico' => null]);
    }

    public function store(SalvarServicoRequest $request, SalvarServico $salvarServico): RedirectResponse
    {
        $salvarServico->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Serviço cadastrado.']);

        return to_route('servicos.index');
    }

    public function edit(Servico $servico): Response
    {
        return Inertia::render('cadastros/servicos/form', ['servico' => ServicoData::fromModel($servico)]);
    }

    public function update(SalvarServicoRequest $request, Servico $servico, SalvarServico $salvarServico): RedirectResponse
    {
        $salvarServico->handle($request->toData(), $servico);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Serviço atualizado.']);

        return to_route('servicos.index');
    }
}
