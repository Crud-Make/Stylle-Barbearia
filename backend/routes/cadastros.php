<?php

declare(strict_types=1);

use App\Http\Controllers\Cadastros\ClienteController;
use App\Http\Controllers\Cadastros\JornadaController;
use App\Http\Controllers\Cadastros\ProfissionalController;
use App\Http\Controllers\Cadastros\ServicoController;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\Servico;
use Illuminate\Support\Facades\Route;

/*
| Cadastros base. Leitura: qualquer integrante ativo da equipe (can nas rotas GET). Escrita: só
| o dono, conferido pelo authorize() de cada Form Request. Nada é apagado, por isso não há DELETE.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('servicos', [ServicoController::class, 'index'])->name('servicos.index')->can('viewAny', Servico::class);
    Route::get('servicos/novo', [ServicoController::class, 'create'])->name('servicos.create')->can('create', Servico::class);
    Route::post('servicos', [ServicoController::class, 'store'])->name('servicos.store');
    Route::get('servicos/{servico}/editar', [ServicoController::class, 'edit'])->name('servicos.edit')->can('update', 'servico');
    Route::put('servicos/{servico}', [ServicoController::class, 'update'])->name('servicos.update');

    Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index')->can('viewAny', Cliente::class);
    Route::get('clientes/novo', [ClienteController::class, 'create'])->name('clientes.create')->can('create', Cliente::class);
    Route::post('clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.edit')->can('update', 'cliente');
    Route::put('clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');

    Route::get('equipe', [ProfissionalController::class, 'index'])->name('profissionais.index')->can('viewAny', Profissional::class);
    Route::get('equipe/novo', [ProfissionalController::class, 'create'])->name('profissionais.create')->can('create', Profissional::class);
    Route::post('equipe', [ProfissionalController::class, 'store'])->name('profissionais.store');
    Route::get('equipe/{profissional}/editar', [ProfissionalController::class, 'edit'])->name('profissionais.edit')->can('update', 'profissional');
    Route::put('equipe/{profissional}', [ProfissionalController::class, 'update'])->name('profissionais.update');
    Route::put('equipe/{profissional}/jornada', [JornadaController::class, 'update'])->name('profissionais.jornada');
});
