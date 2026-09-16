<?php

declare(strict_types=1);

namespace App\Http\Controllers\Expositor;

use App\Http\Controllers\Controller;
use App\Models\MovimentoExpositor;
use App\Queries\Expositor\SituacaoDoExpositorQuery;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Expositor (geladeira de bebidas): estoque de cada bebida e últimas movimentações. A permissão
 * vem da ExpositorPolicy (ver, repor, ajustar).
 */
class ExpositorController extends Controller
{
    public function index(Request $request, SituacaoDoExpositorQuery $situacaoDoExpositor): Response
    {
        $user = $request->user() ?? abort(401);

        return Inertia::render('expositor/index', [
            'expositor' => $situacaoDoExpositor->handle(),
            'podeRepor' => $user->can('repor', MovimentoExpositor::class),
            'podeAjustar' => $user->can('ajustar', MovimentoExpositor::class),
        ]);
    }
}
