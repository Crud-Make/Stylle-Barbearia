<?php

declare(strict_types=1);

use App\Http\Controllers\Painel\MetaController;
use App\Http\Controllers\Painel\PainelController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', PainelController::class)->name('dashboard');
    // Sem profissional na rota, é a meta da barbearia. Só o dono salva (MetaPolicy).
    Route::put('metas/{profissional?}', [MetaController::class, 'update'])->name('metas.salvar');
});

require __DIR__.'/cadastros.php';
require __DIR__.'/agenda.php';
require __DIR__.'/barbeiros.php';
require __DIR__.'/meu.php';
require __DIR__.'/agendar.php';
require __DIR__.'/pagamentos.php';
require __DIR__.'/cardapio.php';
require __DIR__.'/caixa.php';
require __DIR__.'/fiado.php';
require __DIR__.'/planos.php';
require __DIR__.'/financeiro.php';
require __DIR__.'/expositor.php';
require __DIR__.'/loja.php';
require __DIR__.'/settings.php';
