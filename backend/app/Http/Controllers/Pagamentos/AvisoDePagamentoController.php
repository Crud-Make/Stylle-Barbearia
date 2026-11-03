<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pagamentos;

use App\Actions\Pagamentos\RegistrarAvisoDePagamento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pagamentos\AvisoDePagamentoRequest;
use App\Jobs\ConfirmarPagamentoDoLink;
use Illuminate\Http\JsonResponse;

/**
 * Webhook do gateway: guarda o aviso e responde na hora (o gateway desiste depois de 5 s). A
 * conferência e a confirmação do Pix ficam na fila.
 */
class AvisoDePagamentoController extends Controller
{
    public function __invoke(AvisoDePagamentoRequest $request, RegistrarAvisoDePagamento $registrar): JsonResponse
    {
        $cobrancaId = $registrar->handle($request->aviso());

        if ($cobrancaId !== null) {
            ConfirmarPagamentoDoLink::dispatch($cobrancaId);
        }

        return response()->json(['recebido' => true]);
    }
}
