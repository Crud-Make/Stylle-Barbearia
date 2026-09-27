<?php

declare(strict_types=1);

namespace App\Http\Requests\Loja;

use App\Concerns\ClienteNovoDoCaixa;
use App\Data\Loja\ItemDoCarrinhoData;
use App\Data\Loja\VenderDaLojaData;
use App\Enums\FormaPagamento;
use App\Enums\TipoProduto;
use App\Models\Caixa;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Venda do carrinho da loja no caixa de hoje (rota caixa.vendas-loja.store): quem opera o caixa
 * aberto (CaixaPolicy, lancar). Cada produto aparece uma vez no carrinho, com quantidade e a
 * comissão combinada (vazia vira 0).
 */
class VenderDaLojaRequest extends FormRequest
{
    use ClienteNovoDoCaixa;

    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa && $this->user()?->can('lancar', $caixa) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'carrinho_id' => ['required', 'uuid'],
            'vendedor_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where('ativo', true)],
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)->only(FormaPagamento::queEntramNoCaixa())],
            'itens' => ['required', 'array', 'min:1', 'max:30'],
            'itens.*.produto_id' => ['required', 'uuid', 'distinct', Rule::exists('produtos', 'id')->where('tipo', TipoProduto::Revenda->value)->where('ativo', true)],
            'itens.*.quantidade' => ['required', 'integer', 'min:1', 'max:99'],
            'itens.*.comissao_percentual' => ['nullable', 'decimal:0,2', 'min:0', 'max:100'],
            'cliente_id' => ['nullable', 'uuid', Rule::exists('clientes', 'id')],
            ...$this->regrasDoClienteNovoDoCaixa(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'itens.required' => 'Coloque pelo menos um produto no carrinho.',
            'vendedor_id.required' => 'Escolha quem vendeu.',
            'itens.*.comissao_percentual.max' => 'A comissão vai de 0 a 100%.',
            ...$this->mensagensDoClienteNovoDoCaixa(),
        ];
    }

    public function toData(): VenderDaLojaData
    {
        $itens = [];

        foreach (array_keys($this->array('itens')) as $i) {
            $itens[] = new ItemDoCarrinhoData(
                produtoId: $this->string("itens.{$i}.produto_id")->value(),
                quantidade: $this->integer("itens.{$i}.quantidade"),
                comissaoPercentual: $this->filled("itens.{$i}.comissao_percentual") ? $this->string("itens.{$i}.comissao_percentual")->value() : '0',
            );
        }

        $caixa = $this->route('caixa');

        return new VenderDaLojaData(
            carrinhoId: $this->string('carrinho_id')->value(),
            vendedorId: $this->string('vendedor_id')->value(),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
            itens: $itens,
            clienteId: $this->filled('cliente_id') ? $this->string('cliente_id')->value() : null,
            clienteNovo: $this->filled('cliente_novo') ? $this->string('cliente_novo')->trim()->value() : null,
            data: $caixa instanceof Caixa ? $caixa->data->toDateString() : null,
            clienteNovoTelefone: $this->telefoneDoClienteNovo(),
        );
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefoneDoClienteNovo();
        $itens = $this->input('itens');

        if (! is_array($itens)) {
            return;
        }

        $this->merge(['itens' => array_map(function (mixed $item): mixed {
            if (is_array($item) && is_string($item['comissao_percentual'] ?? null) && trim($item['comissao_percentual']) !== '') {
                $item['comissao_percentual'] = Dinheiro::doTexto($item['comissao_percentual']);
            }

            return $item;
        }, $itens)]);
    }
}
