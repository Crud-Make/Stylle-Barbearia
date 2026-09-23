<?php

declare(strict_types=1);

namespace App\Http\Requests\Financeiro;

use App\Models\FechamentoMensal;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Tela do Financeiro (rota financeiro.index), com o mês opcional na query string (?mes=AAAA-MM).
 * Só o dono vê (FechamentoMensalPolicy::ver). Mês futuro vira o mês de hoje.
 */
class VerFinanceiroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ver', FechamentoMensal::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mes' => ['nullable', 'date_format:Y-m'],
        ];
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
