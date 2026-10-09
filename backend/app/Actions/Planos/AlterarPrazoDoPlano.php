<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Models\Assinatura;

/**
 * Muda até quando o plano de um cliente vale (Editar prazo, na aba Planos): o reloginho passa a
 * contar até a data nova. O saldo e o valor não mudam.
 */
final class AlterarPrazoDoPlano
{
    public function handle(Assinatura $assinatura, string $fim): Assinatura
    {
        $assinatura->update(['fim' => $fim]);

        return $assinatura;
    }
}
