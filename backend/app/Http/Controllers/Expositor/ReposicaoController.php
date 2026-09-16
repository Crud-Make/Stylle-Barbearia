<?php

declare(strict_types=1);

namespace App\Http\Controllers\Expositor;

use App\Actions\Expositor\ReporExpositor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expositor\ReporExpositorRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Reposição do expositor. A permissão vem da ExpositorPolicy (repor).
 */
class ReposicaoController extends Controller
{
    public function store(ReporExpositorRequest $request, ReporExpositor $reporExpositor): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $reporExpositor->handle($request->toData(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Reposição registrada.']);

        return to_route('expositor.index');
    }
}
