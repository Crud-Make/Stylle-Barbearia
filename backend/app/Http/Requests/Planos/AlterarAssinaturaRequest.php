<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Data\Planos\AlterarAssinaturaData;
use App\Models\Assinatura;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Correção de um plano na aba Do plano dos Clientes (rota clientes.planos.update), por quem pode
 * (AssinaturaPolicy, update).
 */
class AlterarAssinaturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assinatura = $this->route('assinatura');

        return $assinatura instanceof Assinatura && $this->user()?->can('update', $assinatura) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'uuid', Rule::exists('clientes', 'id')],
            'vendedor_id' => ['nullable', 'uuid', Rule::exists('profissionais', 'id')],
            'observacao' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Escolha o cliente do plano.',
            'observacao.max' => 'A observação pode ter até 500 caracteres.',
        ];
    }

    public function toData(): AlterarAssinaturaData
    {
        return new AlterarAssinaturaData(
            clienteId: $this->string('cliente_id')->value(),
            vendedorId: $this->filled('vendedor_id') ? $this->string('vendedor_id')->value() : null,
            observacao: $this->filled('observacao') ? $this->string('observacao')->trim()->value() : null,
        );
    }
}
