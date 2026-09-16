<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Data\Caixa\AbrirCaixaData;
use App\Models\Caixa;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Abertura do caixa de hoje (rota caixa.abrir). O valor chega como digitado ("150,00").
 */
class AbrirCaixaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('abrir', Caixa::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'valor_abertura' => ['required', 'decimal:0,2', 'min:0', 'max:99999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'valor_abertura.decimal' => 'Informe o valor em reais, como 150,00.',
        ];
    }

    public function toData(): AbrirCaixaData
    {
        return new AbrirCaixaData(data: Hoje::data(), valorAbertura: $this->string('valor_abertura')->value());
    }

    protected function prepareForValidation(): void
    {
        $valor = $this->input('valor_abertura');

        if (is_string($valor) && trim($valor) !== '') {
            $this->merge(['valor_abertura' => Dinheiro::doTexto($valor)]);
        }
    }
}
