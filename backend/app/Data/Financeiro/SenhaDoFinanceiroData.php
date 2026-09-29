<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * A senha nova do Financeiro, em texto, a caminho de ser cifrada (DefinirSenhaDoFinanceiro).
 */
final class SenhaDoFinanceiroData extends Data
{
    public function __construct(
        public string $senha,
    ) {}
}
