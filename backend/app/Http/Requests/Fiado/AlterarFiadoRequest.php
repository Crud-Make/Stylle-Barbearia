<?php

declare(strict_types=1);

namespace App\Http\Requests\Fiado;

use App\Concerns\CamposDoFiado;
use App\Data\Fiado\AlterarFiadoData;
use App\Models\Fiado;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Correção de um inadimplente (rota fiado.update): valor, data e descrição. O cliente não muda;
 * débito já pago é recusado na AlterarFiado.
 */
class AlterarFiadoRequest extends FormRequest
{
    use CamposDoFiado;

    public function authorize(): bool
    {
        $fiado = $this->route('fiado');

        return $fiado instanceof Fiado && $this->user()?->can('update', $fiado) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->regrasDoFiado();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->mensagensDoFiado();
    }

    public function toData(): AlterarFiadoData
    {
        return new AlterarFiadoData(
            valor: $this->string('valor')->value(),
            data: $this->string('data')->value(),
            descricao: $this->descricaoDoFiado(),
        );
    }
}
