<?php

declare(strict_types=1);

namespace App\Http\Requests\Expositor;

use App\Data\Expositor\VenderDoExpositorData;
use App\Enums\FormaPagamento;
use App\Enums\TipoProduto;
use App\Models\Caixa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Venda de bebida do expositor no caixa de hoje (rota caixa.vendas-expositor.store). Quem pode
 * lançar vem da CaixaPolicy (lancar); o estoque é conferido na Action, com a bebida travada.
 */
class VenderDoExpositorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        // Bebida só no caixa de hoje: o estoque do expositor é o de agora.
        return $caixa instanceof Caixa && $caixa->ehDeHoje() && $this->user()?->can('lancar', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'produto_id' => ['required', 'uuid', Rule::exists('produtos', 'id')->where('tipo', TipoProduto::Expositor->value)->where('ativo', true)],
            'quantidade' => ['required', 'integer', 'min:1', 'max:99'],
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)->only(FormaPagamento::queEntramNoCaixa())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produto_id.required' => 'Escolha a bebida.',
            'forma_pagamento.required' => 'Escolha a forma de pagamento.',
        ];
    }

    public function toData(): VenderDoExpositorData
    {
        return new VenderDoExpositorData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            produtoId: $this->string('produto_id')->value(),
            quantidade: $this->integer('quantidade'),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
        );
    }
}
