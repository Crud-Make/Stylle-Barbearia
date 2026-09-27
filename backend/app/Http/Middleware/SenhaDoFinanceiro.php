<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Symfony\Component\HttpFoundation\Response;

/**
 * Senha toda vez que se entra no Financeiro (docs/negocio.md, 27/09). A confirmação é a tela de
 * senha do Fortify; voltando dela (poucos segundos depois), o Financeiro fica liberado enquanto a
 * pessoa estiver nele (trocar de mês, fechar o mês). Sair para outra tela apaga a liberação
 * (EsquecerSenhaDoFinanceiro), e a próxima entrada pede a senha de novo.
 */
final class SenhaDoFinanceiro
{
    /** Chave de sessão da liberação do Financeiro. */
    public const string LIBERADO = 'financeiro.liberado';

    /** Segundos entre confirmar a senha e chegar de volta ao Financeiro. */
    private const int JANELA_DA_CONFIRMACAO = 15;

    public function handle(Request $request, Closure $next): Response
    {
        $sessao = $request->session();

        if ($sessao->get(self::LIBERADO) === true) {
            return $next($request);
        }

        $confirmada = $sessao->get('auth.password_confirmed_at');

        if (is_int($confirmada) && Date::now()->unix() - $confirmada <= self::JANELA_DA_CONFIRMACAO) {
            $sessao->put(self::LIBERADO, true);

            return $next($request);
        }

        // Depois da senha, volta para a tela do Financeiro (um POST, como fechar o mês, não se repete sozinho).
        $sessao->put('url.intended', $request->isMethod('GET') ? $request->fullUrl() : route('financeiro.index'));

        return redirect()->route('password.confirm');
    }
}
