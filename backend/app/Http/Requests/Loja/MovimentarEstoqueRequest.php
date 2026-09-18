<?php

declare(strict_types=1);

namespace App\Http\Requests\Loja;

use App\Data\Loja\MovimentarEstoqueData;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\Produto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Entrada ou saída de estoque de um produto da loja (rota loja.estoque.store). Só o dono (ProdutoPolicy,
 * update) e só produto de revenda. A saída pede o motivo (perda, uso no salão, devolução).
 */
class MovimentarEstoqueRequest extends FormRequest
{
    public function authorize(): bool
    {
        $produto = $this->route('produto');

        return $produto instanceof Produto
            && $produto->tipo === TipoProduto::Revenda
            && $this->user()?->can('update', $produto) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'tipo' => ['required', Rule::in([TipoMovimentoLoja::Entrada->value, TipoMovimentoLoja::Saida->value])],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'motivo' => ['nullable', 'required_if:tipo,saida', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'motivo.required_if' => 'Diga o motivo da saída (perda, uso no salão, devolução).',
            'quantidade.min' => 'A quantidade precisa ser pelo menos 1.',
        ];
    }

    public function toData(): MovimentarEstoqueData
    {
        return new MovimentarEstoqueData(
            tipo: TipoMovimentoLoja::from($this->string('tipo')->value()),
            quantidade: $this->integer('quantidade'),
            motivo: $this->filled('motivo') ? $this->string('motivo')->trim()->value() : null,
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
        );
    }
}
