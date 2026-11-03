<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// DLQ: job que esgota as tentativas vai para failed_jobs (queue:retry para reprocessar).
// Registro com mais de 30 dias sai da tabela.
Schedule::command('queue:prune-failed --hours=720')->daily();

// Link com pagamento: libera a reserva vencida e confere no gateway o Pix que o webhook não avisou.
Schedule::command('agendar:pagamentos')->everyMinute()->withoutOverlapping();
