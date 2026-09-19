<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agenda;

use App\Actions\Cadastros\SalvarCliente;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agenda\CorrigirClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Correção rápida do cliente (nome, aniversário e WhatsApp) sem sair da agenda. Permissão na
 * ClientePolicy (corrigir).
 */
class ClienteDaAgendaController extends Controller
{
    public function update(CorrigirClienteRequest $request, Cliente $cliente, SalvarCliente $salvarCliente): RedirectResponse
    {
        $salvarCliente->handle($request->toData(), $cliente);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente atualizado.']);

        return back();
    }
}
