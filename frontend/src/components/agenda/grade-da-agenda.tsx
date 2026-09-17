import ColunaDaAgenda from '@/components/agenda/coluna-da-agenda';
import HorasDaGrade from '@/components/agenda/horas-da-grade';
import LinhaDoAgora from '@/components/agenda/linha-do-agora';
import { faixaDoDia, faixas } from '@/lib/agenda';
import { hojeIso } from '@/lib/datas';
import type { AgendaDoDiaData, BarbeiroNaAgendaData } from '@/types';

/** Grade do dia: horários nas linhas, um barbeiro por coluna; cabeçalho e horas ficam fixos ao rolar. */
export default function GradeDaAgenda({
    agenda,
    podeMarcar,
    aoMarcar,
}: {
    agenda: AgendaDoDiaData;
    podeMarcar: boolean;
    aoMarcar: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
}) {
    const faixa = faixaDoDia(agenda.barbeiros);

    if (faixa === null) {
        return (
            <div className="bg-card text-muted-foreground rounded-xl border p-10 text-center text-sm">
                😴 Ninguém atende neste dia.
            </div>
        );
    }

    const linhas = faixas(faixa.inicio, faixa.fim);

    return (
        <div className="bg-card max-h-[calc(100svh-19rem)] min-h-80 overflow-auto rounded-xl border">
            <div
                className="grid min-w-max text-sm"
                style={{
                    gridTemplateColumns: `3.5rem repeat(${agenda.barbeiros.length}, minmax(9.5rem, 1fr))`,
                    gridTemplateRows: `auto repeat(${linhas.length}, 2.5rem)`,
                }}
            >
                <div
                    className="bg-card sticky top-0 left-0 z-30 border-b"
                    style={{ gridRow: 1, gridColumn: 1 }}
                />
                {agenda.barbeiros.map((barbeiro, i) => (
                    <div
                        key={barbeiro.id}
                        style={{ gridRow: 1, gridColumn: i + 2 }}
                        className="bg-card sticky top-0 z-20 flex items-baseline justify-between gap-2 border-b border-l px-3 py-2"
                    >
                        <span className="font-semibold">{barbeiro.nome}</span>
                        <span className="text-muted-foreground text-xs tabular-nums">
                            {barbeiro.inicio
                                ? `${barbeiro.inicio}–${barbeiro.fim}`
                                : '🏖️ Folga'}
                        </span>
                    </div>
                ))}

                <HorasDaGrade linhas={linhas} />

                {agenda.barbeiros.map((barbeiro, i) => (
                    <ColunaDaAgenda
                        key={barbeiro.id}
                        barbeiro={barbeiro}
                        coluna={i + 2}
                        linhas={linhas}
                        horarios={agenda.horarios.filter(
                            (h) => h.profissionalId === barbeiro.id,
                        )}
                        podeMarcar={podeMarcar}
                        aoMarcar={aoMarcar}
                    />
                ))}

                {agenda.data === hojeIso() && (
                    <LinhaDoAgora
                        inicioDaGrade={faixa.inicio}
                        faixas={linhas.length}
                    />
                )}
            </div>
        </div>
    );
}
