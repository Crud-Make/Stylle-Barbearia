<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agendar;

use App\Http\Controllers\Controller;
use App\Queries\Agendar\PixDoLinkQuery;
use Illuminate\Http\JsonResponse;

/**
 * Situação do Pix de um horário marcado pelo link, sem login: a tela "Pague com Pix" consulta de
 * 3 em 3 segundos até o pagamento cair ou o prazo vencer. O id do pagamento é um UUID.
 */
class PixDoLinkController extends Controller
{
    public function show(string $pagamento, PixDoLinkQuery $pix): JsonResponse
    {
        return response()->json($pix->handle($pagamento));
    }
}
