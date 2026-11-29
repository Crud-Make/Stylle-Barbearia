<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Data\Planos\CriarPlanoData;
use App\Models\Plano;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/**
 * Plano novo pela aba Planos (rota planos.criar), só pelo dono (PlanoPolicy, create): o nome, que
 * não repete o de nenhum plano (nem dos que saíram da venda), e os mesmos valores da edição.
 */
class CriarPlanoRequest extends AlterarPlanoRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Plano::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:60', Rule::unique('planos', 'nome')],
            ...parent::rules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do plano.',
            'nome.max' => 'O nome do plano vai até 60 letras.',
            'nome.unique' => 'Já existe um plano com esse nome.',
            ...parent::messages(),
        ];
    }

    public function paraCriar(): CriarPlanoData
    {
        return new CriarPlanoData($this->string('nome')->trim()->value(), $this->toData());
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $nome = $this->input('nome');

        if (is_string($nome)) {
            $this->merge(['nome' => trim($nome)]);
        }
    }
}
