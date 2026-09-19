<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Models\Atendimento;
use App\Models\Caixa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Exclusão de um atendimento lançado (rota caixa.atendimentos.destroy, a lixeira da canetinha). Não
 * há campo, só a permissão: as mesmas travas da alteração — enquanto o caixa do dia está aberto, só
 * atendimento daquele dia e nunca corte de plano, que é baixa de assinatura.
 */
class ApagarAtendimentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $caixa = $this->route('caixa');
        $atendimento = $this->route('atendimento');

        return $caixa instanceof Caixa
            && $atendimento instanceof Atendimento
            && $atendimento->forma_pagamento !== null
            && ! $atendimento->assinaturaUso()->exists()
            && $atendimento->data->toDateString() === $caixa->data->toDateString()
            && $this->user()?->can('lancar', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
