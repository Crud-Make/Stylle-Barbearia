<?php

declare(strict_types=1);

namespace App\Http\Requests\Agendar;

use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Página pública de agendamento (rota agendar.index). Barbeiro, dia e serviços na query string só
 * servem para listar os horários livres; tudo é opcional.
 */
class VerHorariosDoLinkRequest extends FormRequest
{
    /** Página aberta: quem tem o link vê os horários livres, sem login. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'barbeiro' => ['nullable', 'uuid'],
            'dia' => ['nullable', 'date_format:Y-m-d'],
            'servicos' => ['nullable', 'array', 'max:10'],
            'servicos.*' => ['uuid'],
        ];
    }

    public function barbeiro(): ?string
    {
        return $this->filled('barbeiro') ? $this->string('barbeiro')->value() : null;
    }

    public function dia(): ?CarbonImmutable
    {
        $dia = $this->string('dia')->value();

        return $dia === '' ? null : CarbonImmutable::createFromFormat('!Y-m-d', $dia, Hoje::FUSO);
    }

    /**
     * @return list<string>
     */
    public function servicoIds(): array
    {
        /** @var list<string> */
        return array_values($this->array('servicos'));
    }
}
