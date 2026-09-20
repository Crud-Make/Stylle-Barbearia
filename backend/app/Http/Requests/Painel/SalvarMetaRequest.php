<?php

declare(strict_types=1);

namespace App\Http\Requests\Painel;

use App\Data\Painel\SalvarMetaData;
use App\Enums\Periodo;
use App\Models\Meta;
use App\Models\Profissional;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Meta de cortes digitada no painel (rota painel.metas.salvar). Sem profissional na rota, é a meta
 * da barbearia. Só o dono salva (MetaPolicy).
 */
class SalvarMetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('salvar', Meta::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'atendimentos' => ['required', 'integer', 'min:1', 'max:999'],
            'periodo' => ['required', Rule::enum(Periodo::class)],
        ];
    }

    public function toData(): SalvarMetaData
    {
        $profissional = $this->route('profissional');

        return new SalvarMetaData(
            profissionalId: $profissional instanceof Profissional ? $profissional->id : null,
            periodo: Periodo::from($this->string('periodo')->value()),
            atendimentos: $this->integer('atendimentos'),
        );
    }
}
