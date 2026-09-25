<?php

declare(strict_types=1);

namespace App\Http\Requests\Indicacoes;

use App\Data\Indicacoes\RegistrarIndicacaoData;
use App\Models\Cliente;
use App\Models\Indicacao;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Indicação de um cliente (rota indicacoes.store): quem indicou, já cadastrado, e o nome de quem
 * ele trouxe, com os espaços arrumados.
 */
class RegistrarIndicacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Indicacao::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'cliente_id' => ['bail', 'required', 'uuid', Rule::exists(Cliente::class, 'id')],
            'indicado_nome' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Escolha o cliente que indicou.',
            'indicado_nome.required' => 'Informe o nome de quem foi indicado.',
        ];
    }

    public function toData(): RegistrarIndicacaoData
    {
        return new RegistrarIndicacaoData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            clienteId: $this->string('cliente_id')->value(),
            indicadoNome: $this->string('indicado_nome')->squish()->value(),
        );
    }
}
