<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Concerns\CamposDoCliente;
use App\Data\SalvarClienteData;
use App\Models\Cliente;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Correção rápida do cliente pela agenda (rota agenda.corrigir-cliente): nome, aniversário e
 * WhatsApp. A observação não vem da agenda e fica como está no cadastro.
 */
class CorrigirClienteRequest extends FormRequest
{
    use CamposDoCliente;

    public function authorize(): bool
    {
        return $this->user()?->can('corrigir', $this->cliente()) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            ...$this->regrasDoCliente('', 'nullable', $this->cliente()->id),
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
        return new SalvarClienteData(...[...$this->camposDoCliente(''), 'observacao' => $this->cliente()->observacao]);
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefone('');
    }

    private function cliente(): Cliente
    {
        $cliente = $this->route('cliente');

        return $cliente instanceof Cliente ? $cliente : abort(404);
    }
}
