<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Concerns\CamposDoCliente;
use App\Data\Agenda\TrocarClienteData;
use App\Data\SalvarClienteData;
use App\Models\Agendamento;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Troca do cliente de um horário marcado (rota agenda.trocar-cliente): um cadastrado ou um novo,
 * com as mesmas regras do cliente novo ao marcar.
 */
class TrocarClienteRequest extends FormRequest
{
    use CamposDoCliente;

    public function authorize(): bool
    {
        $agendamento = $this->route('agendamento');

        return $agendamento instanceof Agendamento && $this->user()?->can('alterar', $agendamento) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $regras = $this->regrasDaEscolhaDeCliente();
        $regras['cliente_id'] = ['required_without:cliente_novo', ...(array) $regras['cliente_id']];

        return $regras;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required_without' => 'Escolha o cliente.',
            'cliente_novo.nome.required_with' => 'Escreva o nome do cliente novo.',
            ...$this->mensagensDoCliente('cliente_novo.'),
        ];
    }

    public function toData(): TrocarClienteData
    {
        return new TrocarClienteData(
            clienteId: $this->filled('cliente_id') ? $this->string('cliente_id')->value() : null,
            clienteNovo: $this->temClienteNovo() ? new SalvarClienteData(...$this->camposDoCliente('cliente_novo.')) : null,
        );
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefone('cliente_novo.');
    }
}
