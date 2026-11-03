<?php

declare(strict_types=1);

namespace App\Http\Requests\Pagamentos;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aviso do gateway de pagamento (webhook). Não tem login nem assinatura: só aceita o gateway
 * configurado e só com o pagamento no link ligado. O corpo é lido pelo próprio gateway e nada é
 * confirmado sem consultá-lo (ConfirmarPagamento).
 */
class AvisoDePagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return config()->boolean('pagamentos.no_link');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gateway' => ['required', Rule::in([config()->string('pagamentos.gateway')])],
        ];
    }

    /** O gateway vem da URL (/webhooks/pagamentos/{gateway}). */
    protected function prepareForValidation(): void
    {
        $this->merge(['gateway' => $this->route('gateway')]);
    }

    /**
     * O corpo como chegou, sem o gateway da URL.
     *
     * @return array<array-key, mixed>
     */
    public function aviso(): array
    {
        return $this->except('gateway');
    }
}
