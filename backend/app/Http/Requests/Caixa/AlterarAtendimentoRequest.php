<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Concerns\CamposDoAtendimento;
use App\Data\Caixa\AlterarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\Caixa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Alteração de um atendimento lançado (rota caixa.atendimentos.update, a canetinha). Só enquanto o
 * caixa do dia está aberto (CaixaPolicy, lancar), só atendimento daquele dia e nunca corte de plano,
 * que não tem forma de pagamento e é baixa de assinatura, nem atendimento que usou combo.
 */
class AlterarAtendimentoRequest extends FormRequest
{
    use CamposDoAtendimento;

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
        return $this->regrasDoAtendimento();
    }

    public function toData(): AlterarAtendimentoData
    {
        return new AlterarAtendimentoData(
            profissionalId: $this->string('profissional_id')->value(),
            servicoIds: $this->servicoIds(),
            valor: $this->string('valor')->value(),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
            caixinha: $this->filled('caixinha') ? $this->string('caixinha')->value() : '0.00',
            clienteId: $this->textoOpcional('cliente_id'),
            clienteNovo: $this->textoOpcional('cliente_novo'),
            clienteNovoTelefone: $this->telefoneDoClienteNovo(),
            infantil: $this->boolean('infantil'),
            observacao: $this->textoOpcional('observacao'),
        );
    }
}
