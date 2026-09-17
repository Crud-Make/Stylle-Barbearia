<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardapio;

use App\Actions\Cardapio\EscolherCorteDoHorario;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cardapio\EscolherCorteRequest;
use App\Models\Agendamento;
use App\Queries\Cardapio\CardapioQuery;
use App\Queries\Cardapio\HorarioEscolhendoCorteQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Vitrine aberta para um horário da agenda: o cliente escolhe o corte e ele fica gravado no horário.
 * Permissão no escolherCorte da AgendamentoPolicy.
 */
class EscolhaDeCorteController extends Controller
{
    public function edit(Agendamento $agendamento, CardapioQuery $cardapio, HorarioEscolhendoCorteQuery $horario): Response
    {
        return Inertia::render('cardapio/index', [
            'cardapio' => $cardapio->handle(comInativos: false),
            'podeGerenciar' => false,
            'horario' => $horario->handle($agendamento->id),
        ]);
    }

    public function update(EscolherCorteRequest $request, Agendamento $agendamento, EscolherCorteDoHorario $escolher): RedirectResponse
    {
        $estilo = $request->estilo();
        $escolher->handle($agendamento, $estilo);

        Inertia::flash('toast', ['type' => 'success', 'message' => $estilo === null ? 'Escolha de corte removida.' : "Corte escolhido: {$estilo->nome}."]);

        return to_route('agenda.index', ['data' => $agendamento->inicio->setTimezone(Hoje::FUSO)->toDateString()]);
    }
}
