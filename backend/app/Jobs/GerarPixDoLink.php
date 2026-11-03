<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Pagamentos\GerarPixDoPagamento;
use App\Actions\Pagamentos\RegistrarFalhaNoPix;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Gera na fila o Pix de um horário marcado pelo link: a chamada ao gateway não roda dentro da
 * requisição do cliente. Esgotadas as tentativas, o horário é liberado (RegistrarFalhaNoPix) e o
 * job fica na failed_jobs.
 */
final class GerarPixDoLink implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /** A reserva dura 15 minutos: tentar por muito mais tempo só prende o horário. */
    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [5, 15];

    public function __construct(public readonly string $pagamentoId) {}

    public function uniqueId(): string
    {
        return $this->pagamentoId;
    }

    public function handle(GerarPixDoPagamento $gerar): void
    {
        $gerar->handle($this->pagamentoId);
    }

    public function failed(?Throwable $erro): void
    {
        app(RegistrarFalhaNoPix::class)->handle($this->pagamentoId);
    }
}
