<?php

declare(strict_types=1);

namespace App\Http\Requests\Caixa;

use App\Models\Caixa;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Tela do caixa (rota caixa.index), com o dia opcional (?data=AAAA-MM-DD). Só o dono escolhe outro
 * dia (CaixaPolicy::escolherDia); para os demais, e para dia futuro, a tela é sempre a de hoje.
 */
class VerCaixaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ver', Caixa::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'data' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function dia(): CarbonImmutable
    {
        $hoje = Hoje::data();
        $data = $this->string('data')->value();
        $pedido = $data === '' ? null : CarbonImmutable::createFromFormat('!Y-m-d', $data, Hoje::FUSO);

        if ($pedido === null || $pedido->toDateString() > $hoje->toDateString()) {
            return $hoje;
        }

        return $this->user()?->can('escolherDia', Caixa::class) === true ? $pedido : $hoje;
    }
}
