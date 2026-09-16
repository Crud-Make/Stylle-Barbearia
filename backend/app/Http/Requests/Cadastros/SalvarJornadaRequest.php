<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Data\Cadastros\DiaDeJornadaData;
use App\Models\Profissional;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Jornada semanal de um profissional (rota profissionais.jornada): os sete dias, cada um com
 * "trabalha" e, se trabalha, entrada, saída e almoço opcional.
 */
class SalvarJornadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profissional = $this->route('profissional');

        return $profissional instanceof Profissional && $this->user()?->can('update', $profissional) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'dias' => ['required', 'array', 'size:7'],
            'dias.*.dia_semana' => ['required', 'integer', 'between:0,6', 'distinct'],
            'dias.*.trabalha' => ['required', 'boolean'],
            'dias.*.inicio' => ['exclude_unless:dias.*.trabalha,true', 'required', 'date_format:H:i'],
            'dias.*.fim' => ['exclude_unless:dias.*.trabalha,true', 'required', 'date_format:H:i', 'after:dias.*.inicio'],
            'dias.*.almoco_inicio' => ['exclude_unless:dias.*.trabalha,true', 'nullable', 'required_with:dias.*.almoco_fim', 'date_format:H:i', 'after:dias.*.inicio'],
            'dias.*.almoco_fim' => ['exclude_unless:dias.*.trabalha,true', 'nullable', 'required_with:dias.*.almoco_inicio', 'date_format:H:i', 'after:dias.*.almoco_inicio', 'before_or_equal:dias.*.fim'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dias.*.inicio.required' => 'Informe a entrada.',
            'dias.*.fim.required' => 'Informe a saída.',
            'dias.*.fim.after' => 'A saída precisa ser depois da entrada.',
            'dias.*.almoco_inicio.required_with' => 'Informe o começo do almoço.',
            'dias.*.almoco_inicio.after' => 'O almoço precisa começar depois da entrada.',
            'dias.*.almoco_fim.required_with' => 'Informe o fim do almoço.',
            'dias.*.almoco_fim.after' => 'O almoço precisa terminar depois de começar.',
            'dias.*.almoco_fim.before_or_equal' => 'O almoço precisa terminar até a saída.',
            '*.date_format' => 'Use o formato de hora, como 09:00.',
        ];
    }

    /**
     * @return list<DiaDeJornadaData>
     */
    public function toData(): array
    {
        $dias = [];

        foreach (array_keys($this->array('dias')) as $i) {
            $trabalha = $this->boolean("dias.{$i}.trabalha");
            $dias[] = new DiaDeJornadaData(
                diaSemana: $this->integer("dias.{$i}.dia_semana"),
                trabalha: $trabalha,
                inicio: $trabalha ? $this->hora("dias.{$i}.inicio") : null,
                fim: $trabalha ? $this->hora("dias.{$i}.fim") : null,
                almocoInicio: $trabalha ? $this->hora("dias.{$i}.almoco_inicio") : null,
                almocoFim: $trabalha ? $this->hora("dias.{$i}.almoco_fim") : null,
            );
        }

        return $dias;
    }

    /**
     * Checkbox desmarcado não é enviado, e campo de hora vazio chega como "": viram false e null.
     */
    protected function prepareForValidation(): void
    {
        $dias = $this->input('dias');

        if (! is_array($dias)) {
            return;
        }

        $this->merge(['dias' => array_map(fn (mixed $dia): mixed => is_array($dia) ? [
            ...array_map(fn (mixed $valor): mixed => $valor === '' ? null : $valor, $dia),
            'trabalha' => filter_var($dia['trabalha'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ] : $dia, $dias)]);
    }

    private function hora(string $campo): ?string
    {
        return $this->filled($campo) ? $this->string($campo)->value() : null;
    }
}
