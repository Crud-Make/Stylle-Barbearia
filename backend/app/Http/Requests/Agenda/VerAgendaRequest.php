<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Models\Agendamento;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Abertura da agenda (rota agenda.index), com o dia opcional na query string (?data=AAAA-MM-DD).
 */
class VerAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ver', Agendamento::class) === true;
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

    /** O dia pedido, ou hoje no fuso da barbearia. */
    public function dia(): CarbonImmutable
    {
        $data = $this->string('data')->value();

        return $data === '' ? Hoje::data() : CarbonImmutable::createFromFormat('!Y-m-d', $data, Hoje::FUSO) ?? Hoje::data();
    }
}
