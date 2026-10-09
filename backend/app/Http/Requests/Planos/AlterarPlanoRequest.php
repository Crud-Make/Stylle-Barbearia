<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Data\Planos\AlterarPlanoData;
use App\Models\Plano;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Edição de um plano à venda (rota planos.valores), só pelo dono (PlanoPolicy, update): preço,
 * atendimentos e prazo. O preço
 * chega como digitado ("200", "200,00") e não pode ser zero: plano sem preço não se vende.
 */
class AlterarPlanoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plano = $this->route('plano');

        return $plano instanceof Plano && $this->user()?->can('update', $plano) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'preco' => ['required', 'decimal:0,2', 'min:0.01', 'max:99999.99'],
            'atendimentos' => ['required', 'integer', 'min:1', 'max:30'],
            'validade_dias' => ['required', 'integer', 'min:1', 'max:365'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'preco.required' => 'Plano sem preço cadastrado.',
            'preco.min' => 'Plano sem preço cadastrado.',
            'preco.decimal' => 'Informe o preço em reais, como 200,00.',
            'atendimentos.required' => 'Informe quantos atendimentos o plano dá.',
            'atendimentos.min' => 'O plano dá pelo menos 1 atendimento.',
            'validade_dias.required' => 'Informe o prazo em dias.',
            'validade_dias.min' => 'O prazo é de pelo menos 1 dia.',
        ];
    }

    public function toData(): AlterarPlanoData
    {
        return new AlterarPlanoData(
            preco: $this->string('preco')->value(),
            atendimentos: $this->integer('atendimentos'),
            validadeDias: $this->integer('validade_dias'),
        );
    }

    protected function prepareForValidation(): void
    {
        $preco = $this->input('preco');

        if (is_string($preco) && trim($preco) !== '') {
            $this->merge(['preco' => Dinheiro::doTexto($preco)]);
        }
    }
}
