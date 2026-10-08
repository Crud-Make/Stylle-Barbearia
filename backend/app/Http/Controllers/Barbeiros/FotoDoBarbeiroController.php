<?php

declare(strict_types=1);

namespace App\Http\Controllers\Barbeiros;

use App\Actions\Cadastros\TrocarFotoDoProfissional;
use App\Http\Controllers\Controller;
use App\Http\Requests\Barbeiros\TrocarFotoRequest;
use App\Models\Profissional;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Troca a foto pela tela do barbeiro (tocar na foto, no sistema ou no app instalado).
 */
class FotoDoBarbeiroController extends Controller
{
    public function __invoke(TrocarFotoRequest $request, Profissional $profissional, TrocarFotoDoProfissional $trocarFoto): RedirectResponse
    {
        $trocarFoto->handle($profissional, $request->foto());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto atualizada.']);

        return back();
    }
}
