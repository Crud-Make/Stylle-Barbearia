<?php

declare(strict_types=1);

namespace App\Http\Controllers\Fiado;

use App\Actions\Fiado\ReceberFiado;
use App\Http\Controllers\Controller;
use App\Http\Requests\Fiado\ReceberFiadoRequest;
use App\Models\Fiado;
use App\Support\Dinheiro;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * "Recebi" do fiado (docs/negocio.md, 27/09): FiadoPolicy::receber no Form Request; o caixa de hoje
 * aberto e o fiado ainda em aberto são conferidos na Action.
 */
class RecebimentoDeFiadoController extends Controller
{
    public function store(ReceberFiadoRequest $request, Fiado $fiado, ReceberFiado $receberFiado): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $dados = $request->toData();
        $recebido = $receberFiado->handle($fiado, $dados, $user);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pagamento recebido: R$ '.number_format(Dinheiro::centavos($recebido->valor) / 100, 2, ',', '.').' '.$dados->forma->comoPagou().'.',
        ]);

        return to_route('fiado.index');
    }
}
