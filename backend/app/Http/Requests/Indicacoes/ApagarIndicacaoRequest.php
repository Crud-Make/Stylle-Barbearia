<?php

declare(strict_types=1);

namespace App\Http\Requests\Indicacoes;

use App\Models\Indicacao;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Exclusão de uma indicação registrada por engano (rota indicacoes.destroy). Não há campo, só a
 * permissão da IndicacaoPolicy.
 */
class ApagarIndicacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $indicacao = $this->route('indicacao');

        return $indicacao instanceof Indicacao && $this->user()?->can('delete', $indicacao) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
