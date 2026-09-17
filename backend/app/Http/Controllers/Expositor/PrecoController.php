<?php

declare(strict_types=1);

namespace App\Http\Controllers\Expositor;

use App\Actions\Expositor\AlterarPrecoDaBebida;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expositor\AlterarPrecoDaBebidaRequest;
use App\Models\Produto;
use App\Support\Dinheiro;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Novo preço de uma bebida. A permissão vem da ExpositorPolicy (ajustar).
 */
class PrecoController extends Controller
{
    public function update(AlterarPrecoDaBebidaRequest $request, Produto $produto, AlterarPrecoDaBebida $alterarPreco): RedirectResponse
    {
        $alterado = $alterarPreco->handle($produto, $request->toData());
        $valor = number_format(Dinheiro::centavos($alterado->preco) / 100, 2, ',', '.');

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$alterado->nome} agora custa R$ {$valor}."]);

        return to_route('expositor.index');
    }
}
