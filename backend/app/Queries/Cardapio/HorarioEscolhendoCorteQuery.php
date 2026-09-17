<?php

declare(strict_types=1);

namespace App\Queries\Cardapio;

use App\Data\Cardapio\HorarioEscolhendoCorteData;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Support\Hoje;

/**
 * Resumo do horário que está escolhendo o corte na vitrine: dia, hora, cliente e barbeiro.
 * Uma consulta com eager loading, sem gravar nada.
 */
final class HorarioEscolhendoCorteQuery
{
    public function handle(string $agendamentoId): HorarioEscolhendoCorteData
    {
        $horario = Agendamento::query()
            ->with(['cliente:id,nome', 'profissional:id,nome'])
            ->findOrFail($agendamentoId);
        $inicio = $horario->inicio->setTimezone(Hoje::FUSO);

        return new HorarioEscolhendoCorteData(
            id: $horario->id,
            data: $inicio->toDateString(),
            hora: $inicio->format('H:i'),
            cliente: $horario->cliente instanceof Cliente ? $horario->cliente->nome : $horario->observacao,
            barbeiro: $horario->profissional instanceof Profissional ? $horario->profissional->nome : '',
            estiloDeCorteId: $horario->estilo_de_corte_id,
        );
    }
}
