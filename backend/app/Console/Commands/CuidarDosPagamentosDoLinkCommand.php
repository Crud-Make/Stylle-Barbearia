<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Agendar\ExpirarReservasVencidas;
use App\Jobs\ConfirmarPagamentoDoLink;
use App\Models\PagamentoDoLink;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * De minuto em minuto (routes/console.php): libera as reservas vencidas e manda conferir no gateway
 * os Pix ainda sem confirmação, para o horário não depender só do webhook chegar.
 */
#[Signature('agendar:pagamentos')]
#[Description('Libera reservas vencidas do link e confere no gateway os Pix sem confirmação.')]
final class CuidarDosPagamentosDoLinkCommand extends Command
{
    public function handle(ExpirarReservasVencidas $expirar): int
    {
        $liberados = $expirar->handle();
        $conferidos = 0;

        foreach (PagamentoDoLink::aConferir()->pluck('cobranca_id') as $cobrancaId) {
            if (is_string($cobrancaId)) {
                ConfirmarPagamentoDoLink::dispatch($cobrancaId);
                $conferidos++;
            }
        }

        $this->info(sprintf('%d reserva(s) liberada(s), %d Pix mandado(s) conferir.', $liberados, $conferidos));

        return self::SUCCESS;
    }
}
