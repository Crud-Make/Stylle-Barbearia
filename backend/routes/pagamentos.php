<?php

declare(strict_types=1);

use App\Http\Controllers\Pagamentos\AvisoDePagamentoController;
use Illuminate\Support\Facades\Route;

/*
| Avisos dos gateways de pagamento, sem login e sem CSRF (bootstrap/app.php). O gateway da URL
| tem de ser o configurado (AvisoDePagamentoRequest).
*/

Route::post('webhooks/pagamentos/{gateway}', AvisoDePagamentoController::class)
    ->middleware('throttle:120,1')
    ->name('pagamentos.aviso');
