<?php

declare(strict_types=1);

namespace App\Http\Requests\Fiado;

use App\Concerns\CamposDoFiado;
use App\Data\Fiado\LancarFiadoData;
use App\Models\Cliente;
use App\Models\Fiado;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Inadimplente lançado à mão (rota fiado.store): o cliente, já cadastrado, quanto deve, desde
 * quando e o porquê.
 */
class LancarFiadoRequest extends FormRequest
{
    use CamposDoFiado;

    public function authorize(): bool
    {
        return $this->user()?->can('create', Fiado::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'cliente_id' => ['bail', 'required', 'uuid', Rule::exists(Cliente::class, 'id')],
            ...$this->regrasDoFiado(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Escolha o cliente que está devendo.',
            ...$this->mensagensDoFiado(),
        ];
    }

    public function toData(): LancarFiadoData
    {
        return new LancarFiadoData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            clienteId: $this->string('cliente_id')->value(),
            valor: $this->string('valor')->value(),
            data: $this->string('data')->value(),
            descricao: $this->descricaoDoFiado(),
        );
    }
}
