<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Models\Plano;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * A lixeira de um plano à venda (rota planos.apagar). Não há campo, só a permissão da PlanoPolicy.
 */
class ApagarPlanoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plano = $this->route('plano');

        return $plano instanceof Plano && $this->user()?->can('delete', $plano) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
