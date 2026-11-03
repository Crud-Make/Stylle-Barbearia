<?php

declare(strict_types=1);

namespace App\Actions\Agendar;

use App\Actions\Agenda\MarcarHorario;
use App\Data\Agenda\MarcarHorarioData;
use App\Data\Agendar\AgendarPeloLinkData;
use App\Enums\OrigemAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Support\JanelaDoLink;
use Illuminate\Support\Facades\DB;

/**
 * O cliente marca sozinho pelo link. O horário entra direto na agenda, como se a atendente
 * marcasse, mas só dentro da janela do link. O cliente é achado pelo telefone; se é novo, é
 * cadastrado com o nome digitado (o nome de quem já existe não muda).
 *
 * Com o pagamento no link ligado (config pagamentos.no_link), o horário fica guardado esperando o
 * Pix por pagamentos.reserva_min minutos e ganha o pagamento pendente (CobrarHorarioPeloLink).
 */
final class AgendarPeloLink
{
    public function __construct(
        private readonly MarcarHorario $marcarHorario,
        private readonly CobrarHorarioPeloLink $cobrar,
    ) {}

    public function handle(AgendarPeloLinkData $dados): Agendamento
    {
        if (! JanelaDoLink::aceita($dados->inicio)) {
            throw new HorarioIndisponivel(sprintf(
                'Pelo link dá para marcar a partir de %d hora antes e até %d dias à frente.',
                intdiv(JanelaDoLink::ANTECEDENCIA_MIN, 60),
                JanelaDoLink::DIAS,
            ));
        }

        // Se o horário não cabe, o cliente recém-cadastrado também é desfeito.
        return DB::transaction(function () use ($dados): Agendamento {
            $cliente = Cliente::query()->createOrFirst(['telefone' => $dados->telefone], ['nome' => $dados->nome]);
            $cobrarNoLink = config()->boolean('pagamentos.no_link');

            $agendamento = $this->marcarHorario->handle(new MarcarHorarioData(
                chaveIdempotencia: $dados->chaveIdempotencia,
                profissionalId: $dados->profissionalId,
                clienteId: $cliente->id,
                inicio: $dados->inicio,
                servicoIds: $dados->servicoIds,
                observacao: null,
                origem: OrigemAgendamento::Link,
                reservadoAte: $cobrarNoLink ? now()->toImmutable()->addMinutes(config()->integer('pagamentos.reserva_min')) : null,
            ));

            // Já carregado: quem chama sabe se há Pix a gerar sem outra consulta.
            return $agendamento->setRelation('pagamento', $cobrarNoLink ? $this->cobrar->handle($agendamento) : null);
        });
    }
}
