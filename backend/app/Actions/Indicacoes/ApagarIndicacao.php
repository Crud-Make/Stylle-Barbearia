<?php

declare(strict_types=1);

namespace App\Actions\Indicacoes;

use App\Models\Indicacao;

/**
 * Apaga uma indicação registrada por engano; os pontos dela somem do ranking.
 */
final class ApagarIndicacao
{
    public function handle(Indicacao $indicacao): void
    {
        $indicacao->delete();
    }
}
