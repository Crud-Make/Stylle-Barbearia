<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Actions\Cadastros\SalvarCliente;
use App\Data\Agenda\TrocarClienteData;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use Illuminate\Support\Facades\DB;

/**
 * Põe outro cliente num horário ainda marcado: um já cadastrado ou um novo, cadastrado na mesma
 * transação. Repetir o envio com o mesmo cliente não muda nada.
 */
final class TrocarClienteDoHorario
{
    public function __construct(private readonly SalvarCliente $salvarCliente) {}

    public function handle(Agendamento $agendamento, TrocarClienteData $dados): Agendamento
    {
        if (! $agendamento->estaMarcado()) {
            throw new HorarioIndisponivel('Só dá para trocar o cliente de horário ainda marcado.');
        }

        return DB::transaction(function () use ($agendamento, $dados): Agendamento {
            $clienteId = $dados->clienteNovo === null ? $dados->clienteId : $this->salvarCliente->handle($dados->clienteNovo)->id;
            $agendamento->update(['cliente_id' => $clienteId]);

            return $agendamento;
        });
    }
}
