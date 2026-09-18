<?php

declare(strict_types=1);

namespace App\Http\Controllers\Loja;

use App\Actions\Loja\VenderDaLoja;
use App\Http\Controllers\Controller;
use App\Http\Requests\Loja\VenderDaLojaRequest;
use App\Models\Caixa;
use App\Support\Dinheiro;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Carrinho da loja vendido no caixa do dia. A permissão vem da CaixaPolicy (lancar).
 */
class VendaDaLojaController extends Controller
{
    public function store(VenderDaLojaRequest $request, Caixa $caixa, VenderDaLoja $venderDaLoja): RedirectResponse
    {
        $vendas = $venderDaLoja->handle($request->toData());
        $total = $vendas->sum(fn ($venda): int => Dinheiro::centavos($venda->valor_total));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Venda registrada: R$ '.number_format($total / 100, 2, ',', '.').'.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }
}
