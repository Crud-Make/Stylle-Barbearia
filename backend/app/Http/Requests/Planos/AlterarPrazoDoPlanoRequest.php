<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Models\Assinatura;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Novo prazo de um plano (rota planos.prazo): a data até quando vale, não antes do início do
 * plano. Dono e atendentes (AssinaturaPolicy, update).
 */
class AlterarPrazoDoPlanoRequest extends FormRequest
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
        $assinatura = $this->route('assinatura');
        $inicio = $assinatura instanceof Assinatura ? $assinatura->inicio->toDateString() : 'today';

        return [
            'fim' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$inicio],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fim.required' => 'Escolha até quando o plano vale.',
            'fim.date_format' => 'Escolha até quando o plano vale.',
            'fim.after_or_equal' => 'O prazo não pode ser antes do início do plano.',
        ];
    }
}
