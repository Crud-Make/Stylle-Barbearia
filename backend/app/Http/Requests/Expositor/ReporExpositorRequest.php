<?php

declare(strict_types=1);

namespace App\Http\Requests\Expositor;

use App\Data\Expositor\ReporExpositorData;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Support\Coluna;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reposição do expositor (rota expositor.reposicoes.store): só as bebidas que receberam unidades.
 * Dono e atendente, pela ExpositorPolicy (repor).
 */
class ReporExpositorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('repor', MovimentoExpositor::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'itens' => ['required', 'array', 'min:1', 'max:50'],
            'itens.*.produto_id' => ['required', 'uuid', 'distinct', Rule::exists('produtos', 'id')->where('tipo', TipoProduto::Expositor->value)],
            'itens.*.quantidade' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'itens.required' => 'Informe quantas unidades entraram de pelo menos uma bebida.',
        ];
    }

    public function toData(): ReporExpositorData
    {
        $quantidades = [];

        foreach ($this->array('itens') as $item) {
            $item = is_array($item) ? $item : [];
            $quantidades[Coluna::texto($item['produto_id'] ?? '')] = Coluna::inteiro($item['quantidade'] ?? 0);
        }

        return new ReporExpositorData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            quantidades: $quantidades,
        );
    }
}
