<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

/**
 * No app do barbeiro (APP_AREA=barbeiro, segundo projeto da Vercel) só abrem o Ranking, os
 * Barbeiros (com a troca de foto), o Meu painel, o login e o cadastro, e as configurações da conta.
 * Qualquer outra tela leva ao Ranking, a primeira tela do app; escrita nas telas da barbearia dá
 * 404. No sistema completo, não faz nada.
 */
class SoMeuPainelNaAreaDoBarbeiro
{
    /**
     * Rotas que o app do barbeiro abre, pelo começo do nome. Rota sem nome (health check, o
     * redirecionamento de /settings) também passa.
     */
    private const array LIBERADAS = [
        'meu.', 'barbeiros.', 'acesso.aguardando', 'login', 'logout', 'register', 'password.', 'verification.',
        'two-factor.', 'passkey.', 'well-known.', 'profile.', 'user-password.', 'security.',
        'appearance.', 'storage.', 'boost.',
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nome = $request->route()?->getName();

        if (Config::string('app.area') !== 'barbeiro' || $nome === null || self::liberada($nome)) {
            return $next($request);
        }

        abort_unless($request->isMethod('GET') || $request->isMethod('HEAD'), 404);

        return redirect()->route('barbeiros.ranking');
    }

    private static function liberada(string $nome): bool
    {
        foreach (self::LIBERADAS as $comeco) {
            if (str_starts_with($nome, $comeco)) {
                return true;
            }
        }

        return false;
    }
}
