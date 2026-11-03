<?php

declare(strict_types=1);

namespace App\Queries\Agenda;

use App\Data\Agenda\AgendaDoDiaData;
use App\Data\Agenda\BarbeiroNaAgendaData;
use App\Data\Agenda\HorarioMarcadoData;
use App\Data\Agenda\ServicoParaMarcarData;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Cardapio\CortesParaEscolherQuery;
use App\Support\Aniversario;
use App\Support\Dinheiro;
use App\Support\Fotos;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * Agenda de um dia: quem atende e em que jornada, os horários marcados com o corte escolhido no
 * cardápio (cancelados somem, porque liberam a vaga) e os serviços ativos. Quatro consultas, sem
 * N+1, sem gravar nada.
 *
 * Índices usados: agendamentos_inicio_idx, horarios_trabalho (profissional_id, dia_semana) unique.
 */
final class AgendaDoDiaQuery
{
    public function __construct(private readonly CortesParaEscolherQuery $cortes) {}

    public function handle(CarbonImmutable $dia): AgendaDoDiaData
    {
        return new AgendaDoDiaData(
            data: $dia->toDateString(),
            barbeiros: $this->barbeiros($dia),
            horarios: $this->horarios($dia),
            servicos: $this->servicos(),
            cortes: $this->cortes->handle(),
        );
    }

    /**
     * @return array<int, BarbeiroNaAgendaData>
     */
    private function barbeiros(CarbonImmutable $dia): array
    {
        $jornadas = HorarioTrabalho::query()->where('dia_semana', $dia->dayOfWeek)->get()->keyBy('profissional_id');

        return Profissional::query()
            ->where('ativo', true)
            ->where('faz_atendimento', true)
            ->orderBy('nome')
            ->get(['id', 'nome', 'foto_path'])
            ->map(function (Profissional $profissional) use ($jornadas): BarbeiroNaAgendaData {
                $jornada = $jornadas->get($profissional->id);

                return new BarbeiroNaAgendaData(
                    id: $profissional->id,
                    nome: $profissional->nome,
                    inicio: self::hora($jornada?->inicio),
                    fim: self::hora($jornada?->fim),
                    fotoUrl: Fotos::url($profissional->foto_path),
                );
            })
            ->all();
    }

    /**
     * @return array<int, HorarioMarcadoData>
     */
    private function horarios(CarbonImmutable $dia): array
    {
        $comeco = $dia->setTimezone(Hoje::FUSO)->startOfDay();

        return Agendamento::query()
            ->where('inicio', '>=', $comeco->utc())
            ->where('inicio', '<', $comeco->addDay()->utc())
            ->where('status', '!=', StatusAgendamento::Cancelado)
            ->with(['cliente:id,nome,telefone,aniversario', 'servicos:id,nome', 'estiloDeCorte:id,nome,foto_path', 'pagamento:id,agendamento_id,status'])
            ->orderBy('inicio')
            ->get()
            ->map(fn (Agendamento $horario): HorarioMarcadoData => new HorarioMarcadoData(
                id: $horario->id,
                profissionalId: $horario->profissional_id,
                inicio: $horario->inicio->setTimezone(Hoje::FUSO)->format('H:i'),
                fim: $horario->fim->setTimezone(Hoje::FUSO)->format('H:i'),
                status: $horario->status,
                origem: $horario->origem,
                clienteId: $horario->cliente_id,
                cliente: $horario->cliente?->nome,
                telefone: $horario->cliente?->telefone,
                aniversarioNaSemana: Aniversario::naSemana($horario->cliente?->aniversario, $dia),
                servicos: $horario->servicos->pluck('nome')->implode(' + '),
                observacao: $horario->observacao,
                corte: $horario->estiloDeCorte?->nome,
                corteFotoUrl: Fotos::url($horario->estiloDeCorte?->foto_path),
                pagoNoLink: $horario->pagamento?->status === StatusPagamento::Pago,
                reservadoAte: $horario->reservado_ate?->toIso8601String(),
            ))
            ->all();
    }

    /**
     * @return array<int, ServicoParaMarcarData>
     */
    private function servicos(): array
    {
        return Servico::query()
            ->where('ativo', true)
            ->orderBy('categoria')
            ->orderBy('nome')
            ->get()
            ->map(fn (Servico $servico): ServicoParaMarcarData => new ServicoParaMarcarData(
                id: $servico->id,
                nome: $servico->nome,
                categoria: $servico->categoria,
                duracaoMin: $servico->duracao_min,
                precoCentavos: Dinheiro::centavos($servico->preco),
            ))
            ->all();
    }

    /** "09:00:00" → "09:00". */
    private static function hora(?string $hora): ?string
    {
        return $hora === null ? null : substr($hora, 0, 5);
    }
}
