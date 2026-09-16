import ColunaDoBarbeiro from '@/components/agenda/coluna-do-barbeiro';
import {
    agoraEmMinutos,
    ALTURA_DA_FAIXA,
    faixaDoDia,
    faixas,
    hojeIso,
    paraHora,
} from '@/lib/agenda';
import type {
    AgendaDoDiaData,
    BarbeiroNaAgendaData,
    HorarioMarcadoData,
} from '@/types';

/** Grade do dia: uma coluna por barbeiro, faixas de 30 min e a hora de cada linha à esquerda. */
export default function GradeDaAgenda({
    agenda,
    podeMarcar,
    aoEscolherVaga,
    aoAbrirHorario,
}: {
    agenda: AgendaDoDiaData;
    podeMarcar: boolean;
    aoEscolherVaga: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
    aoAbrirHorario: (horario: HorarioMarcadoData) => void;
}) {
    const faixa = faixaDoDia(agenda.barbeiros);

    if (faixa === null) {
        return (
            <div className="bg-card text-muted-foreground rounded-xl border p-10 text-center text-sm shadow-sm">
                Ninguém atende neste dia. Escolha outro dia para marcar.
            </div>
        );
    }

    const linhas = faixas(faixa.inicio, faixa.fim);
    const agora = agenda.data === hojeIso() ? agoraEmMinutos() : null;

    return (
        <div className="bg-card overflow-x-auto rounded-xl border shadow-sm">
            <div
                className="grid min-w-max"
                style={{
                    gridTemplateColumns: `3.75rem repeat(${agenda.barbeiros.length}, minmax(11rem, 1fr))`,
                }}
            >
                <div className="bg-card sticky left-0 z-30 border-b" />
                {agenda.barbeiros.map((barbeiro) => (
                    <div
                        key={barbeiro.id}
                        className="border-b border-l px-3 py-2.5"
                    >
                        <p className="font-semibold">{barbeiro.nome}</p>
                        <p className="text-muted-foreground text-xs tabular-nums">
                            {barbeiro.inicio
                                ? `${barbeiro.inicio} às ${barbeiro.fim} · ${agenda.horarios.filter((h) => h.profissionalId === barbeiro.id && h.status !== 'faltou').length} marcados`
                                : 'Folga'}
                        </p>
                    </div>
                ))}

                <div className="bg-card sticky left-0 z-20">
                    {linhas.map((minuto) => (
                        <div
                            key={minuto}
                            style={{ height: ALTURA_DA_FAIXA }}
                            className="text-muted-foreground -translate-y-2 pr-2 text-right text-xs tabular-nums"
                        >
                            {minuto % 60 === 0 ? paraHora(minuto) : ''}
                        </div>
                    ))}
                </div>
                {agenda.barbeiros.map((barbeiro) => (
                    <ColunaDoBarbeiro
                        key={barbeiro.id}
                        barbeiro={barbeiro}
                        linhas={linhas}
                        horarios={agenda.horarios.filter(
                            (h) => h.profissionalId === barbeiro.id,
                        )}
                        agora={agora}
                        podeMarcar={podeMarcar}
                        aoEscolherVaga={aoEscolherVaga}
                        aoAbrirHorario={aoAbrirHorario}
                    />
                ))}
            </div>
        </div>
    );
}
