<?php

declare(strict_types=1);

namespace App\Http\Requests\Loja;

use App\Enums\TipoProduto;
use App\Models\Produto;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Tela da Loja (rota loja.index). Produto e mês na query string (?produto=<uuid>&mes=AAAA-MM) só
 * servem ao modal de vendas do produto; os dois são opcionais. Mês futuro vira o mês de hoje.
 */
class VerLojaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Produto::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'produto' => ['nullable', 'uuid', Rule::exists('produtos', 'id')->where('tipo', TipoProduto::Revenda->value)],
            'mes' => ['nullable', 'date_format:Y-m'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produto.uuid' => 'Esse produto não é da loja.',
            'produto.exists' => 'Esse produto não é da loja.',
            'mes.date_format' => 'Escolha o mês.',
        ];
    }

    public function produto(): ?string
    {
        return $this->filled('produto') ? $this->string('produto')->value() : null;
    }

    /** O dia 1 do mês pedido, ou do mês de hoje no fuso da barbearia. */
    public function mes(): CarbonImmutable
    {
        $atual = Hoje::data()->startOfMonth();
        $mes = $this->string('mes')->value();
        $pedido = $mes === '' ? null : CarbonImmutable::createFromFormat('!Y-m', $mes, Hoje::FUSO);

        return $pedido === null || $pedido->greaterThan($atual) ? $atual : $pedido;
    }
}
