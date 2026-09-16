<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\SalvarCliente;
use App\Data\ClienteData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\SalvarClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Clientes, com busca por nome ou telefone. A permissão vem da ClientePolicy.
 */
class ClienteController extends Controller
{
    public function index(Request $request): Response
    {
        $busca = $request->string('busca')->trim()->value();

        $clientes = Cliente::query()
            ->buscando($busca)
            ->orderBy('nome')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('cadastros/clientes/index', [
            'clientes' => ClienteData::collect($clientes),
            'busca' => $busca,
            'podeGerenciar' => $request->user()?->can('create', Cliente::class) === true,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('cadastros/clientes/form', ['cliente' => null]);
    }

    public function store(SalvarClienteRequest $request, SalvarCliente $salvarCliente): RedirectResponse
    {
        $salvarCliente->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente cadastrado.']);

        return to_route('clientes.index');
    }

    public function edit(Cliente $cliente): Response
    {
        return Inertia::render('cadastros/clientes/form', ['cliente' => ClienteData::fromModel($cliente)]);
    }

    public function update(SalvarClienteRequest $request, Cliente $cliente, SalvarCliente $salvarCliente): RedirectResponse
    {
        $salvarCliente->handle($request->toData(), $cliente);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente atualizado.']);

        return to_route('clientes.index');
    }
}
