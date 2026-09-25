<?php

declare(strict_types=1);

namespace App\Http\Requests\Barbeiros;

use App\Models\Profissional;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Telas dos barbeiros (rotas barbeiros.index, barbeiros.show e barbeiros.ranking), com o mês opcional na query string
 * (?mes=AAAA-MM). A equipe toda vê; o valor em R$ segue ProfissionalPolicy::verFaturamento.
 */
class VerMesDosBarbeirosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Profissional::class) === true;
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

    /** O primeiro dia do mês pedido, ou do mês de hoje no fuso da barbearia. */
    public function mes(): CarbonImmutable
    {
        $mes = $this->string('mes')->value();

        return ($mes === '' ? null : CarbonImmutable::createFromFormat('!Y-m', $mes, Hoje::FUSO)) ?? Hoje::data()->startOfMonth();
    }
}
