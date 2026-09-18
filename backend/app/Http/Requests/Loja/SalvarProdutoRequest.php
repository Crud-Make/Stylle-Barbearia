<?php

declare(strict_types=1);

namespace App\Http\Requests\Loja;

use App\Data\Loja\SalvarProdutoData;
use App\Enums\TipoProduto;
use App\Models\Produto;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Cadastro e alteração de produto da loja (rotas loja.store e loja.update). Só o dono, pela
 * ProdutoPolicy, e só produto de revenda (as bebidas são do Expositor). Preço como se digita
 * ("25,00"); comissão em percentual, vazia para sem comissão.
 */
class SalvarProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $produto = $this->route('produto');

        if ($produto instanceof Produto) {
            return $produto->tipo === TipoProduto::Revenda && $this->user()?->can('update', $produto) === true;
        }

        return $this->user()?->can('create', Produto::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'preco' => ['required', 'decimal:0,2', 'min:0', 'max:99999.99'],
            'comissao_percentual' => ['nullable', 'decimal:0,2', 'min:0', 'max:100'],
            'ativo' => ['boolean'],
            'estoque_minimo' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'preco.decimal' => 'Informe o preço em reais, como 25,00.',
            'comissao_percentual.decimal' => 'Informe a comissão em %, como 20 ou 33,33.',
            'comissao_percentual.max' => 'A comissão vai de 0 a 100%.',
        ];
    }

    public function toData(): SalvarProdutoData
    {
        return new SalvarProdutoData(
            nome: $this->string('nome')->trim()->value(),
            preco: $this->string('preco')->value(),
            comissaoPercentual: $this->filled('comissao_percentual') ? $this->string('comissao_percentual')->value() : null,
            ativo: $this->boolean('ativo'),
            estoqueMinimo: $this->filled('estoque_minimo') ? $this->integer('estoque_minimo') : 3,
        );
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['ativo' => $this->boolean('ativo')]);

        foreach (['preco', 'comissao_percentual'] as $campo) {
            $texto = $this->input($campo);

            if (is_string($texto) && trim($texto) !== '') {
                $this->merge([$campo => Dinheiro::doTexto($texto)]);
            }
        }
    }
}
