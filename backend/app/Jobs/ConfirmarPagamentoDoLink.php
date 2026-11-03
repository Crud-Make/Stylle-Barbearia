<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Pagamentos\ConfirmarPagamento;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Confere no gateway e confirma o Pix de uma cobrança. Disparado pelo webhook e pela conferência
 * de minuto em minuto (agendar:pagamentos). Único por cobrança: dois avisos juntos viram um job só.
 * Esgotadas as tentativas, fica na failed_jobs (DLQ) sem travar a fila.
 */
final class ConfirmarPagamentoDoLink implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** @var list<int> */
    public array $backoff = [10, 60, 300, 900];

    public function __construct(public readonly string $cobrancaId) {}

    public function uniqueId(): string
    {
        return $this->cobrancaId;
    }

    public function handle(ConfirmarPagamento $confirmar): void
    {
        $confirmar->handle($this->cobrancaId);
    }
}
