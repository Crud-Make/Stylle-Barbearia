<?php

declare(strict_types=1);

namespace App\Http\Requests\Expositor;

use App\Data\Expositor\AjustarExpositorData;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Acerto de contagem de uma bebida do expositor (rota expositor.ajustes.store). Só o dono, pela
 * ExpositorPolicy (ajustar), e só em produto do expositor.
 */
class AjustarExpositorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $produto = $this->route('produto');

        return $produto instanceof Produto
            && $produto->tipo === TipoProduto::Expositor
            && $this->user()?->can('ajustar', MovimentoExpositor::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'estoque' => ['required', 'integer', 'min:0', 'max:9999'],
            'motivo' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    public function toData(): AjustarExpositorData
    {
        return new AjustarExpositorData(
            estoqueContado: $this->integer('estoque'),
            motivo: $this->string('motivo')->trim()->value(),
        );
    }
}
