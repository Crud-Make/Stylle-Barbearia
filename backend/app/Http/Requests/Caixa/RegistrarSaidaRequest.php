<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Data\Caixa\RegistrarSaidaData;
use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Saída de dinheiro no caixa de hoje (rota caixa.saidas.store). O valor chega como digitado
 * ("89,90"); no vale, o profissional é obrigatório.
 */
class RegistrarSaidaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa && $this->user()?->can('registrarSaida', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'decimal:0,2', 'min:0.01', 'max:99999.99'],
            'categoria' => ['required', Rule::enum(CategoriaDespesa::class)],
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)->only(FormaPagamento::queEntramNoCaixa())],
            'profissional_id' => ['bail', Rule::requiredIf($this->ehVale()), 'nullable', 'uuid', Rule::exists(Profissional::class, 'id')->where('ativo', true)],
            'descontar_da_comissao' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'valor.decimal' => 'Informe o valor em reais, como 89,90.',
            'valor.min' => 'O valor precisa ser maior que zero.',
            'profissional_id.required' => 'Escolha quem recebeu o vale.',
        ];
    }

    public function toData(): RegistrarSaidaData
    {
        return new RegistrarSaidaData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            descricao: $this->string('descricao')->trim()->value(),
            valor: $this->string('valor')->value(),
            categoria: CategoriaDespesa::from($this->string('categoria')->value()),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
            profissionalId: $this->ehVale() ? $this->string('profissional_id')->value() : null,
            descontarDaComissao: $this->ehVale() && $this->boolean('descontar_da_comissao'),
        );
    }

    /**
     * Valor digitado vira decimal; o checkbox desmarcado não é enviado e vira false.
     */
    protected function prepareForValidation(): void
    {
        $valor = $this->input('valor');

        if (is_string($valor) && trim($valor) !== '') {
            $this->merge(['valor' => Dinheiro::doTexto($valor)]);
        }

        $this->merge(['descontar_da_comissao' => $this->boolean('descontar_da_comissao')]);
    }

    private function ehVale(): bool
    {
        return $this->input('categoria') === CategoriaDespesa::Vale->value;
    }
}
