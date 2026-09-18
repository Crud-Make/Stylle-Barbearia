<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Tela de quem criou conta e ainda não foi ligado a ninguém da equipe. Quem já foi liberado segue
 * para o painel (é o que o botão "Já fui liberado" faz ao recarregar).
 */
class AguardandoLiberacaoController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user() ?? abort(401);

        if ($user->papel() !== null) {
            return to_route('dashboard');
        }

        return Inertia::render('auth/aguardando-liberacao', [
            'nome' => $user->name,
            'email' => $user->email,
            // Profissional desativado também não entra, mas não adianta pedir liberação de novo.
            'desativado' => $user->profissional !== null,
        ]);
    }
}
