<?php

declare(strict_types=1);

namespace App\Support;

/**
 * A liberação do Financeiro na sessão: a senha certa grava (SenhaDoFinanceiroController), o
 * middleware SenhaDoFinanceiro confere e sair para outra tela apaga (EsquecerSenhaDoFinanceiro;
 * docs/negocio.md, 27/09 e 28/09).
 */
final class LiberacaoDoFinanceiro
{
    /** Chave de sessão da liberação do Financeiro. */
    public const string CHAVE = 'financeiro.liberado';
}
