<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Data\SalvarClienteData;
use App\Models\Cliente;
use App\Support\Telefone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro e alteração de cliente (rotas clientes.store e clientes.update).
 *
 * O telefone chega como a atendente digitou e é validado já em E.164, para a unicidade valer
 * entre "(61) 99999-8888" e "61999998888".
 */
class SalvarClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $cliente = $this->cliente();

        return $cliente === null
            ? $this->user()?->can('create', Cliente::class) === true
            : $this->user()?->can('update', $cliente) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['nullable', 'string', 'regex:/^\+[1-9]\d{7,14}$/', Rule::unique(Cliente::class)->ignore($this->cliente()?->id)],
            'observacao' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'telefone.regex' => 'Informe o telefone com DDD, como (61) 99999-8888.',
            'telefone.unique' => 'Este telefone já é de outro cliente.',
        ];
    }

    public function toData(): SalvarClienteData
    {
        return new SalvarClienteData(
            nome: $this->string('nome')->trim()->value(),
            telefone: $this->filled('telefone') ? $this->string('telefone')->value() : null,
            observacao: $this->filled('observacao') ? $this->string('observacao')->trim()->value() : null,
        );
    }

    /**
     * Telefone reconhecido vai em E.164; o que não dá para reconhecer segue como veio e cai no regex.
     */
    protected function prepareForValidation(): void
    {
        $telefone = $this->input('telefone');

        if (is_string($telefone) && trim($telefone) !== '') {
            $this->merge(['telefone' => Telefone::normalizar($telefone) ?? $telefone]);
        }
    }

    private function cliente(): ?Cliente
    {
        $cliente = $this->route('cliente');

        return $cliente instanceof Cliente ? $cliente : null;
    }
}
