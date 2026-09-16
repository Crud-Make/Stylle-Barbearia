<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\SalvarJornada;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\SalvarJornadaRequest;
use App\Models\Profissional;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Jornada semanal de um profissional, salva na tela de edição da equipe.
 */
class JornadaController extends Controller
{
    public function update(SalvarJornadaRequest $request, Profissional $profissional, SalvarJornada $salvarJornada): RedirectResponse
    {
        $salvarJornada->handle($profissional, $request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Jornada salva.']);

        return to_route('profissionais.edit', $profissional);
    }
}
