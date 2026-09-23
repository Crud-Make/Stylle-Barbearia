<?php

declare(strict_types=1);

namespace App\Http\Requests\Financeiro;

use App\Data\Financeiro\FecharMesData;
use App\Models\FechamentoMensal;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Fechar o mês no Financeiro (rota financeiro.fechar): o mês, que já precisa ter terminado, e uma
 * observação opcional. Só o dono (FechamentoMensalPolicy::fechar).
 */
class FecharMesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('fechar', FechamentoMensal::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mes' => ['required', 'date_format:Y-m', 'before:'.Hoje::data()->format('Y-m')],
            'observacao' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mes.required' => 'Escolha o mês.',
            'mes.date_format' => 'Escolha o mês.',
            'mes.before' => 'O mês só fecha depois do último dia: no dia 1 do mês seguinte.',
        ];
    }

    public function mes(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('!Y-m', $this->string('mes')->value(), Hoje::FUSO) ?? Hoje::data()->startOfMonth();
    }

    public function toData(): FecharMesData
    {
        return new FecharMesData(
            mes: $this->string('mes')->value(),
            observacao: $this->filled('observacao') ? $this->string('observacao')->trim()->value() : null,
        );
    }
}
