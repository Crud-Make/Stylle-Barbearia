<?php

declare(strict_types=1);

namespace App\Actions\Financeiro;

use App\Data\Financeiro\SenhaDoFinanceiroData;
use App\Models\Configuracao;
use Illuminate\Support\Facades\Hash;

/**
 * Cria ou troca a senha própria do Financeiro, guardando só o hash em configuracoes. A senha nova
 * substitui a anterior (uma linha só, pela chave).
 */
final class DefinirSenhaDoFinanceiro
{
    public function handle(SenhaDoFinanceiroData $dados): void
    {
        Configuracao::query()->updateOrCreate(
            ['chave' => Configuracao::SENHA_DO_FINANCEIRO],
            ['valor' => ['hash' => Hash::make($dados->senha)]],
        );
    }
}
