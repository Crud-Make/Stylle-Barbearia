<?php

declare(strict_types=1);

namespace App\Http\Controllers\Planos;

use App\Actions\Combos\VenderCombo;
use App\Actions\Planos\ExcluirPlano;
use App\Http\Controllers\Controller;
use App\Http\Requests\Combos\VenderComboRequest;
use App\Http\Requests\Planos\ExcluirPlanoRequest;
use App\Models\Assinatura;
use App\Models\Caixa;
use App\Models\Plano;
use App\Queries\Combos\CombosAVendaQuery;
use App\Queries\Planos\ClientesDoPlanoQuery;
use App\Queries\Planos\OpcoesDoPlanoQuery;
use App\Queries\Planos\PlanosAVendaQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Aba Planos: os clientes do plano com uma fileira de quadradinhos por serviço (o dia de cada vinda)
 * e os dias que faltam para vencer. Registrar um cliente no plano e marcar a vinda passam pelo caixa
 * de hoje, aberto, como no Caixa: a venda entra na gaveta e a vinda (VindaDoPlanoController) é um
 * atendimento pago pelo plano, com a comissão de quem atendeu. Ver: AssinaturaPolicy::viewAny na
 * rota; escrever: CaixaPolicy (lancar) nos Form Requests.
 */
class PlanoController extends Controller
{
    public function index(Request $request, ClientesDoPlanoQuery $clientesDoPlano, OpcoesDoPlanoQuery $opcoes, CombosAVendaQuery $combos, PlanosAVendaQuery $planosAVenda): Response
    {
        $user = $request->user() ?? abort(401);
        $caixaDeHoje = Caixa::doDia(Hoje::data())->first();
        $podeLancar = $caixaDeHoje !== null && $user->can('lancar', $caixaDeHoje);

        return Inertia::render('planos/index', [
            'planos' => $clientesDoPlano->handle(),
            'hoje' => Hoje::data()->toDateString(),
            // Sem o caixa de hoje aberto, a tela só mostra: a venda e a vinda entram nele.
            'caixaId' => $podeLancar ? $caixaDeHoje->id : null,
            'combos' => $podeLancar ? $combos->handle() : [],
            'opcoes' => $podeLancar ? $opcoes->handle() : null,
            // Preço, cabelos, barbas e prazo de cada plano: só o dono edita.
            'planosAVenda' => $user->can('update', new Plano) ? $planosAVenda->handle() : null,
        ]);
    }

    public function store(VenderComboRequest $request, Caixa $caixa, VenderCombo $venderCombo): RedirectResponse
    {
        $assinatura = $venderCombo->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => ($assinatura->cliente->nome ?? 'Cliente').' entrou no plano.']);

        return to_route('planos.index');
    }

    public function destroy(ExcluirPlanoRequest $request, Assinatura $assinatura, ExcluirPlano $excluirPlano): RedirectResponse
    {
        $cliente = $assinatura->cliente->nome ?? 'cliente';
        $excluirPlano->handle($assinatura);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Plano de {$cliente} excluído."]);

        return to_route('planos.index');
    }
}
