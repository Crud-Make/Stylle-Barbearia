<?php

declare(strict_types=1);

namespace App\Http\Controllers\Acesso;

use App\Http\Controllers\Controller;
use App\Http\Requests\Acesso\EntrarSemSenhaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * App do barbeiro sem senha: tocou no nome, entra como aquele barbeiro e fica lembrado no celular.
 */
class EntrarSemSenhaController extends Controller
{
    public function __invoke(EntrarSemSenhaRequest $request): RedirectResponse
    {
        $usuario = $request->usuario();
        abort_if($usuario === null, 403);

        Auth::login($usuario, remember: true);
        $request->session()->regenerate();

        return redirect()->route('barbeiros.ranking');
    }
}
