import ColunaDaAgenda from '@/components/agenda/coluna-da-agenda';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { faixaDoDia, faixas, paraHora } from '@/lib/agenda';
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
        <div className="bg-card max-h-[calc(100svh-13rem)] min-h-80 overflow-auto rounded-xl border">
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
                        className="bg-card sticky top-0 z-20 flex items-center justify-between gap-2 border-b border-l px-3 py-2"
                    >
                        <span className="flex items-center gap-2 font-semibold">
                            <FotoDoProfissional
                                nome={barbeiro.nome}
                                fotoUrl={barbeiro.fotoUrl}
                                className="size-7"
                                classeDasIniciais="text-[0.625rem]"
                            />
                            {barbeiro.nome}
                        </span>
                        <span className="text-muted-foreground text-xs tabular-nums">
                            {barbeiro.inicio
                                ? `${barbeiro.inicio}–${barbeiro.fim}`
                                : '🏖️ Folga'}
                        </span>
                    </div>
                ))}

                {linhas.map((minuto, i) => (
                    <div
                        key={minuto}
                        style={{ gridRow: i + 2, gridColumn: 1 }}
                        className="bg-card text-muted-foreground sticky left-0 z-10 border-b pt-1 pr-2 text-right text-xs tabular-nums"
                    >
                        {paraHora(minuto)}
                    </div>
                ))}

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
            </div>
        </div>
    );
}
