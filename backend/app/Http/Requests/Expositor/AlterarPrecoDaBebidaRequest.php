<?php

declare(strict_types=1);

namespace App\Http\Requests\Expositor;

use App\Data\Expositor\AlterarPrecoDaBebidaData;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Novo preço de uma bebida do expositor (rota expositor.precos.update). Só o dono, pela
 * ExpositorPolicy (ajustar), e só em produto do expositor. Aceita o valor como se digita: "10,50".
 */
class AlterarPrecoDaBebidaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $produto = $this->route('produto');

        return $produto instanceof Produto
            && $produto->tipo === TipoProduto::Expositor
            && $this->user()?->can('ajustar', MovimentoExpositor::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'preco' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'preco.min' => 'O preço precisa ser maior que zero.',
        ];
    }

    public function toData(): AlterarPrecoDaBebidaData
    {
        return new AlterarPrecoDaBebidaData(
            preco: number_format(Dinheiro::centavos($this->string('preco')->value()) / 100, 2, '.', ''),
        );
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['preco' => Dinheiro::doTexto($this->string('preco')->value())]);
    }
}
