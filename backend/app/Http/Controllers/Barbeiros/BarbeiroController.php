<?php

declare(strict_types=1);

namespace App\Http\Controllers\Barbeiros;

use App\Data\Cadastros\BarbeiroDoMesData;
use App\Data\Cadastros\NumerosDaAgendaData;
use App\Data\ProfissionalData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Barbeiros\VerMesDosBarbeirosRequest;
use App\Models\Profissional;
use App\Queries\Cadastros\BarbeirosDoMesQuery;
use App\Queries\Cadastros\CortesDoBarbeiroQuery;
use App\Queries\Cadastros\CortesFeitosQuery;
use App\Queries\Cadastros\NumerosDaAgendaQuery;
use App\Queries\Cadastros\ProximosHorariosQuery;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Barbeiros no mês (menu "Barbeiros"): quantos cortes cada um fechou, quantos com cliente cadastrado e quanto
 * faturou, com os números da agenda; a tela de cada um lista os próximos horários, cada corte e os
 * clientes. O valor em R$ passa pela ProfissionalPolicy.
 */
class BarbeiroController extends Controller
{
    public function index(VerMesDosBarbeirosRequest $request, BarbeirosDoMesQuery $barbeiros): Response
    {
        $mes = $request->mes();

        return Inertia::render('barbeiros/index', [
            'mes' => $mes->format('Y-m'),
            'barbeiros' => array_map(
                fn (BarbeiroDoMesData $barbeiro): BarbeiroDoMesData => $request->user()?->can('verFaturamento', [Profissional::class, $barbeiro->id]) === true ? $barbeiro : $barbeiro->semFaturamento(),
                $barbeiros->handle($mes),
            ),
        ]);
    }

    public function show(VerMesDosBarbeirosRequest $request, Profissional $profissional, CortesDoBarbeiroQuery $cortes, NumerosDaAgendaQuery $agenda, ProximosHorariosQuery $proximos, CortesFeitosQuery $cortesFeitos): Response
    {
        $mes = $request->mes();
        $doMes = $cortes->handle($profissional, $mes);

        return Inertia::render('barbeiros/show', [
            'profissional' => ProfissionalData::fromModel($profissional)->semSalario(),
            'cortes' => $request->user()?->can('verFaturamento', [Profissional::class, $profissional->id]) === true ? $doMes : $doMes->semFaturamento(),
            'agenda' => $agenda->handle($mes, $profissional->id)[$profissional->id] ?? NumerosDaAgendaData::vazia(),
            'proximos' => $proximos->handle($profissional),
            'cortesFeitos' => $cortesFeitos->handle($profissional, $mes),
        ]);
    }
}
