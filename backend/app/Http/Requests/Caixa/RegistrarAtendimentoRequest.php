<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Concerns\CamposDoAtendimento;
use App\Data\Caixa\RegistrarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Models\Caixa;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Lançamento de atendimento no caixa de hoje (rota caixa.atendimentos.store). Valores chegam como
 * digitados ("30", "30,00"); a chave de idempotência vem da tela. Os campos em comum com a
 * alteração estão em CamposDoAtendimento.
 */
class RegistrarAtendimentoRequest extends FormRequest
{
    use CamposDoAtendimento;

    public function authorize(): bool
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa && $this->user()?->can('lancar', $caixa) === true;
    }

    /**
     * Travas do fiado (docs/negocio.md, 27/09): precisa de quem deve, de valor a receber, não leva
     * caixinha e não se mistura com o plano.
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->input('forma_pagamento') !== FormaPagamento::Fiado->value) {
                return;
            }

            foreach ($this->problemasDoFiado() as $campo => $mensagem) {
                $validator->errors()->add($campo, $mensagem);
            }
        }];
    }

    /**
     * @return array<string, string>
     */
    private function problemasDoFiado(): array
    {
        return array_filter([
            'cliente_id' => $this->filled('cliente_id') || $this->filled('cliente_novo') ? null : 'Inadimplente precisa do cliente: quem vai pagar depois.',
            'caixinha' => $this->emReais('caixinha') > 0 ? 'Inadimplente não leva caixinha.' : null,
            'valor' => $this->emReais('valor') > 0 ? null : 'Inadimplente precisa de um valor a receber.',
            'forma_pagamento' => $this->filled('assinatura_id') ? 'Inadimplente não vale junto com o plano.' : null,
        ]);
    }

    /**
     * Valor já normalizado no prepareForValidation ("30.00"); vazio ou inválido conta como zero,
     * e as regras de sempre dão o erro de formato.
     */
    private function emReais(string $campo): float
    {
        $valor = $this->input($campo);

        return is_numeric($valor) ? (float) $valor : 0.0;
    }

    private function caixa(): Caixa
    {
        $caixa = $this->route('caixa');

        return $caixa instanceof Caixa ? $caixa : abort(404);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            ...$this->regrasDoAtendimento(),
            // Com combo, a forma só é pedida se sobrar valor a pagar (conferido em RegistrarAtendimento).
            'forma_pagamento' => ['nullable', 'required_without:assinatura_id', Rule::enum(FormaPagamento::class)],
            'assinatura_id' => ['nullable', 'uuid', Rule::exists('assinaturas', 'id')],
            'estilo_de_corte_id' => ['nullable', 'uuid', Rule::exists('estilos_de_corte', 'id')->where('ativo', true)],
        ];
    }

    public function toData(): RegistrarAtendimentoData
    {
        return new RegistrarAtendimentoData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            profissionalId: $this->string('profissional_id')->value(),
            servicoIds: $this->servicoIds(),
            valor: $this->string('valor')->value(),
            formaPagamento: $this->filled('forma_pagamento') ? FormaPagamento::from($this->string('forma_pagamento')->value()) : null,
            caixinha: $this->filled('caixinha') ? $this->string('caixinha')->value() : '0.00',
            clienteId: $this->textoOpcional('cliente_id'),
            observacao: $this->textoOpcional('observacao'),
            estiloDeCorteId: $this->textoOpcional('estilo_de_corte_id'),
            clienteNovo: $this->textoOpcional('cliente_novo'),
            clienteNovoTelefone: $this->telefoneDoClienteNovo(),
            infantil: $this->boolean('infantil'),
            data: $this->caixa()->data->toDateString(),
            assinaturaId: $this->textoOpcional('assinatura_id'),
        );
    }
}
