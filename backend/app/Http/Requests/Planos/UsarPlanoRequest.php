<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/**
 * Vinda marcada na aba Planos ("+ Cabelo", "+ Barba"): é um lançamento do caixa de hoje pago pelo
 * plano, com as mesmas regras e permissão (CaixaPolicy, lancar) do RegistrarAtendimentoRequest. Aqui
 * o plano e o cliente são obrigatórios.
 */
class UsarPlanoRequest extends RegistrarAtendimentoRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'assinatura_id' => ['required', 'uuid', Rule::exists('assinaturas', 'id')],
            'cliente_id' => ['required', 'uuid', Rule::exists('clientes', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'profissional_id.required' => 'Escolha quem atendeu.',
        ];
    }
}
