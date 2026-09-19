<?php

declare(strict_types=1);

namespace App\Http\Controllers\Combos;

use App\Actions\Combos\VenderCombo;
use App\Http\Controllers\Controller;
use App\Http\Requests\Combos\VenderComboRequest;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Combo do Clube de Vantagens vendido no caixa do dia. A permissão vem da CaixaPolicy (lancar).
 */
class VendaDeComboController extends Controller
{
    public function store(VenderComboRequest $request, Caixa $caixa, VenderCombo $venderCombo): RedirectResponse
    {
        $assinatura = $venderCombo->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Combo vendido para '.($assinatura->cliente->nome ?? 'o cliente').'.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }
}
