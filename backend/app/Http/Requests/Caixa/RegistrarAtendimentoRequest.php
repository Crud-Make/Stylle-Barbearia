<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Data\Caixa\RegistrarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Caixa;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Lançamento de atendimento no caixa de hoje (rota caixa.atendimentos.store). Valores chegam como
 * digitados ("30", "30,00"); a chave de idempotência vem da tela.
 */
class RegistrarAtendimentoRequest extends FormRequest
{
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
            'chave_idempotencia' => ['required', 'uuid'],
            'profissional_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where(fn (Builder $query) => $query
                ->where('ativo', true)
                ->where(fn (Builder $query) => $query->where('papel', Papel::Barbeiro->value)->orWhere('faz_atendimento', true)))],
            'servicos' => ['required', 'array', 'min:1', 'max:10'],
            'servicos.*' => ['required', 'uuid', 'distinct', Rule::exists('servicos', 'id')->where('ativo', true)],
            'valor' => ['required', 'decimal:0,2', 'min:0', 'max:99999.99'],
            'forma_pagamento' => ['required', Rule::enum(FormaPagamento::class)],
            'caixinha' => ['nullable', 'decimal:0,2', 'min:0', 'max:99999.99'],
            'cliente_id' => ['nullable', 'uuid', Rule::exists('clientes', 'id')],
            'observacao' => ['nullable', 'string', 'max:1000'],
            'estilo_de_corte_id' => ['nullable', 'uuid', Rule::exists('estilos_de_corte', 'id')->where('ativo', true)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'valor.decimal' => 'Informe o valor em reais, como 30,00.',
            'caixinha.decimal' => 'Informe a caixinha em reais, como 5,00.',
            'servicos.required' => 'Escolha pelo menos um serviço.',
        ];
    }

    public function toData(): RegistrarAtendimentoData
    {
        return new RegistrarAtendimentoData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            profissionalId: $this->string('profissional_id')->value(),
            servicoIds: array_values($this->collect('servicos')->map(fn (mixed $id): string => Coluna::texto($id))->all()),
            valor: $this->string('valor')->value(),
            formaPagamento: FormaPagamento::from($this->string('forma_pagamento')->value()),
            caixinha: $this->filled('caixinha') ? $this->string('caixinha')->value() : '0.00',
            clienteId: $this->filled('cliente_id') ? $this->string('cliente_id')->value() : null,
            observacao: $this->filled('observacao') ? $this->string('observacao')->trim()->value() : null,
            estiloDeCorteId: $this->filled('estilo_de_corte_id') ? $this->string('estilo_de_corte_id')->value() : null,
        );
    }

    protected function prepareForValidation(): void
    {
        foreach (['valor', 'caixinha'] as $campo) {
            $texto = $this->input($campo);

            if (is_string($texto) && trim($texto) !== '') {
                $this->merge([$campo => Dinheiro::doTexto($texto)]);
            }
        }
    }
}
