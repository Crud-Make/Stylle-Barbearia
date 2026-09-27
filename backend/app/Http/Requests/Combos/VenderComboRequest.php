<?php

declare(strict_types=1);

namespace App\Http\Requests\Combos;

use App\Concerns\ClienteNovoDoCaixa;
use App\Data\Combos\VenderComboData;
use App\Enums\FormaPagamento;
use App\Models\Caixa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Venda de um combo do Clube de Vantagens no caixa aberto (rota caixa.combos.store), por quem opera
 * o caixa (CaixaPolicy, lancar). O cliente é obrigatório: escolhido na busca ou cadastrado pelo nome.
 */
class VenderComboRequest extends FormRequest
{
    use ClienteNovoDoCaixa;

    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa && $this->user()?->can('lancar', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'plano_id' => ['required', 'uuid', Rule::exists('planos', 'id')->where('ativo', true)],
            'cliente_id' => ['nullable', 'required_without:cliente_novo', 'uuid', Rule::exists('clientes', 'id')],
            ...$this->regrasDoClienteNovoDoCaixa(),
            'vendedor_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where('ativo', true)],
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)->only(FormaPagamento::queEntramNoCaixa())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plano_id.required' => 'Escolha o combo.',
            'cliente_id.required_without' => 'O combo fica no nome do cliente: escolha ou digite o nome.',
            'vendedor_id.required' => 'Escolha quem vendeu.',
            ...$this->mensagensDoClienteNovoDoCaixa(),
        ];
    }

    public function toData(): VenderComboData
    {
        $caixa = $this->route('caixa');

        return new VenderComboData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            planoId: $this->string('plano_id')->value(),
            clienteId: $this->filled('cliente_id') ? $this->string('cliente_id')->value() : null,
            clienteNovo: $this->filled('cliente_novo') ? $this->string('cliente_novo')->trim()->value() : null,
            vendedorId: $this->string('vendedor_id')->value(),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
            data: $caixa instanceof Caixa ? $caixa->data->toDateString() : now()->toDateString(),
            clienteNovoTelefone: $this->telefoneDoClienteNovo(),
        );
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefoneDoClienteNovo();
    }
}
