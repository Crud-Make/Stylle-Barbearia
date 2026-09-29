<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\LiberacaoDoFinanceiro;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Senha toda vez que se entra no Financeiro, a senha própria dele (docs/negocio.md, 27/09 e 28/09).
 * A senha certa (SenhaDoFinanceiroController) libera o Financeiro enquanto a pessoa estiver nele
 * (trocar de mês, fechar o mês). Sair para outra tela apaga a liberação (EsquecerSenhaDoFinanceiro),
 * e a próxima entrada pede a senha de novo.
 */
final class SenhaDoFinanceiro
{
    /** Chave de sessão da liberação do Financeiro. */
    public const string LIBERADO = LiberacaoDoFinanceiro::CHAVE;

    public function handle(Request $request, Closure $next): Response
    {
        $sessao = $request->session();

        if ($sessao->get(self::LIBERADO) === true) {
            return $next($request);
        }

        // Depois da senha, volta para a tela do Financeiro (um POST, como fechar o mês, não se repete sozinho).
        $sessao->put('url.intended', $request->isMethod('GET') ? $request->fullUrl() : route('financeiro.index'));

        return redirect()->route('financeiro.senha');
    }
}
