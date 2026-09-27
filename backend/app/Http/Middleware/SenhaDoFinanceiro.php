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

    /** A confirmação de senha que já liberou uma entrada: cada confirmação vale uma vez. */
    private const string CONFIRMACAO_USADA = 'financeiro.confirmacao_usada';

    /** Segundos entre confirmar a senha e chegar de volta ao Financeiro. */
    private const int JANELA_DA_CONFIRMACAO = 15;

    public function handle(Request $request, Closure $next): Response
    {
        $sessao = $request->session();

        if ($sessao->get(self::LIBERADO) === true) {
            return $next($request);
        }

        $confirmada = $sessao->get('auth.password_confirmed_at');

        if ($this->acabouDeConfirmar($confirmada, $sessao->get(self::CONFIRMACAO_USADA))) {
            $sessao->put(self::LIBERADO, true);
            $sessao->put(self::CONFIRMACAO_USADA, $confirmada);

            return $next($request);
        }

        // Depois da senha, volta para a tela do Financeiro (um POST, como fechar o mês, não se repete sozinho).
        $sessao->put('url.intended', $request->isMethod('GET') ? $request->fullUrl() : route('financeiro.index'));

        return redirect()->route('password.confirm');
    }

    /**
     * A senha acabou de ser confirmada na tela do Fortify e essa confirmação ainda não liberou
     * nenhuma entrada: sair e voltar logo depois não reaproveita a mesma senha.
     */
    private function acabouDeConfirmar(mixed $confirmada, mixed $usada): bool
    {
        return is_int($confirmada)
            && $confirmada !== $usada
            && Date::now()->unix() - $confirmada <= self::JANELA_DA_CONFIRMACAO;
    }
}
