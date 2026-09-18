<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Data\Caixa\AbrirCaixaData;
use App\Models\Caixa;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Abertura do caixa (rota caixa.abrir): de hoje, ou de um dia passado do mês quando o dono manda
 * a data (CaixaPolicy::abrirNoDia). O valor chega como digitado ("150,00").
 */
class AbrirCaixaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('abrirNoDia', [Caixa::class, $this->dia()]) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'valor_abertura' => ['required', 'decimal:0,2', 'min:0', 'max:99999.99'],
            'data' => ['nullable', 'date_format:Y-m-d'],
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
        return new AbrirCaixaData(data: $this->dia(), valorAbertura: $this->string('valor_abertura')->value());
    }

    /** O dia do caixa: o mandado pela tela (?data=) ou hoje. Data inválida vira hoje e a regra decide. */
    public function dia(): CarbonImmutable
    {
        $data = $this->string('data')->value();

        return $data === '' ? Hoje::data() : (CarbonImmutable::createFromFormat('!Y-m-d', $data, Hoje::FUSO) ?: Hoje::data());
    }

    protected function prepareForValidation(): void
    {
        $valor = $this->input('valor_abertura');

        if (is_string($valor) && trim($valor) !== '') {
            $this->merge(['valor_abertura' => Dinheiro::doTexto($valor)]);
        }
    }
}
