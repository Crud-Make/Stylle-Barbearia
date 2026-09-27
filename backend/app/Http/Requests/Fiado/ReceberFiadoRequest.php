<?php

declare(strict_types=1);

namespace App\Http\Requests\Fiado;

use App\Data\Fiado\ReceberFiadoData;
use App\Enums\FormaPagamento;
use App\Models\Fiado;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * "Recebi" de um fiado (rota fiado.receber): a forma em que o cliente pagou.
 */
class ReceberFiadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $fiado = $this->route('fiado');

        return $fiado instanceof Fiado && $this->user()?->can('receber', $fiado) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)->only(FormaPagamento::queEntramNoCaixa())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'forma_pagamento.required' => 'Escolha como o cliente pagou: Pix, Dinheiro ou Cartão.',
            'forma_pagamento.enum' => 'Escolha como o cliente pagou: Pix, Dinheiro ou Cartão.',
        ];
    }

    public function toData(): ReceberFiadoData
    {
        return new ReceberFiadoData(FormaPagamento::from($this->string('forma_pagamento')->value()));
    }
}
