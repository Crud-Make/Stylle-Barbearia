<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardapio;

use App\Actions\Cardapio\SalvarEstiloDeCorte;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cardapio\SalvarEstiloDeCorteRequest;
use App\Models\EstiloDeCorte;
use App\Queries\Cardapio\CardapioQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Cardápio de cortes: vitrine para o cliente escolher e cadastro dos estilos pelo dono.
 * Permissão na EstiloDeCortePolicy (can na rota de leitura, authorize() nas de escrita).
 */
class CardapioController extends Controller
{
    public function index(Request $request, CardapioQuery $cardapio): Response
    {
        $podeGerenciar = $request->user()?->can('create', EstiloDeCorte::class) === true;

        return Inertia::render('cardapio/index', [
            'cardapio' => $cardapio->handle(comInativos: $podeGerenciar),
            'podeGerenciar' => $podeGerenciar,
            'horario' => null,
        ]);
    }

    public function store(SalvarEstiloDeCorteRequest $request, SalvarEstiloDeCorte $salvar): RedirectResponse
    {
        $salvar->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Corte adicionado ao cardápio.']);

        return to_route('cardapio.index');
    }

    public function update(SalvarEstiloDeCorteRequest $request, EstiloDeCorte $estilo, SalvarEstiloDeCorte $salvar): RedirectResponse
    {
        $salvar->handle($request->toData(), $estilo);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Corte atualizado.']);

        return to_route('cardapio.index');
    }
}
