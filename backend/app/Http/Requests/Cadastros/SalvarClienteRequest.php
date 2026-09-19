<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Concerns\CamposDoCliente;
use App\Data\SalvarClienteData;
use App\Models\Cliente;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Cadastro e alteração de cliente (rotas clientes.store e clientes.update). Telefone e aniversário
 * seguem as regras de CamposDoCliente.
 */
class SalvarClienteRequest extends FormRequest
{
    use CamposDoCliente;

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
            'observacao' => ['nullable', 'string', 'max:1000'],
            ...$this->regrasDoCliente('', $this->cliente() === null ? 'required' : 'nullable', $this->cliente()?->id),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->mensagensDoCliente('');
    }

    public function toData(): SalvarClienteData
    {
        return new SalvarClienteData(...$this->camposDoCliente(''));
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefone('');
    }

    private function cliente(): ?Cliente
    {
        $cliente = $this->route('cliente');

        return $cliente instanceof Cliente ? $cliente : null;
    }
}
