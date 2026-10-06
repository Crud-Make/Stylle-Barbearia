<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Campos que lançar e editar um inadimplente têm em comum: o valor como é digitado ("30", "30,00"),
 * a data do débito (nunca no futuro) e a descrição opcional.
 *
 * @phpstan-require-extends FormRequest
 */
trait CamposDoFiado
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function regrasDoFiado(): array
    {
        return [
            'valor' => ['required', 'decimal:0,2', 'min:0.01', 'max:99999.99'],
            'data' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.Hoje::data()->toDateString()],
            'descricao' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function mensagensDoFiado(): array
    {
        return [
            'valor.required' => 'Informe quanto o cliente deve.',
            'valor.decimal' => 'Informe o valor em reais, como 30,00.',
            'valor.min' => 'O valor precisa ser maior que zero.',
            'data.required' => 'Informe a data do débito.',
            'data.date_format' => 'Informe a data do débito.',
            'data.before_or_equal' => 'A data do débito não pode ser no futuro.',
        ];
    }

    protected function descricaoDoFiado(): ?string
    {
        $descricao = $this->string('descricao')->squish()->value();

        return $descricao === '' ? null : $descricao;
    }

    /**
     * Valor digitado vira decimal.
     */
    protected function prepareForValidation(): void
    {
        $valor = $this->input('valor');

        if (is_string($valor) && trim($valor) !== '') {
            $this->merge(['valor' => Dinheiro::doTexto($valor)]);
        }
    }
}
