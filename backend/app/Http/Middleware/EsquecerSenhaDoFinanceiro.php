<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Saiu do Financeiro, a liberação da senha acaba (SenhaDoFinanceiro). Não contam como saída o
 * próprio Financeiro, a tela de senha e o prefetch dos links do menu (o Inertia carrega a página
 * ao passar o mouse, sem a pessoa sair de onde está).
 */
final class EsquecerSenhaDoFinanceiro
{
    public function handle(Request $request, Closure $next): Response
    {
        $rota = $request->route()?->getName() ?? '';
        $ficaNoFinanceiro = str_starts_with($rota, 'financeiro.') || str_starts_with($rota, 'password.confirm');

        if (! $ficaNoFinanceiro && ! $request->prefetch() && $request->hasSession()) {
            $request->session()->forget(SenhaDoFinanceiro::LIBERADO);
        }

        return $next($request);
    }
}
