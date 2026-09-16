<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Data\Caixa\FecharCaixaData;
use App\Models\Caixa;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Fechamento do caixa (rota caixa.fechar): dinheiro contado na gaveta e observação opcional.
 */
class FecharCaixaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa && $this->user()?->can('fechar', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'valor_contado' => ['required', 'decimal:0,2', 'min:0', 'max:99999.99'],
            'observacao' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'valor_contado.decimal' => 'Informe o valor em reais, como 350,00.',
        ];
    }

    public function toData(): FecharCaixaData
    {
        return new FecharCaixaData(
            valorContado: $this->string('valor_contado')->value(),
            observacao: $this->filled('observacao') ? $this->string('observacao')->trim()->value() : null,
        );
    }

    protected function prepareForValidation(): void
    {
        $valor = $this->input('valor_contado');

        if (is_string($valor) && trim($valor) !== '') {
            $this->merge(['valor_contado' => Dinheiro::doTexto($valor)]);
        }
    }
}
