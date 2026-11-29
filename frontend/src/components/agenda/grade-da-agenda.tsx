import CabecalhoDaGrade from '@/components/agenda/cabecalho-da-grade';
import ColunaDaAgenda from '@/components/agenda/coluna-da-agenda';
import HorasDaGrade from '@/components/agenda/horas-da-grade';
import LinhaDoAgora from '@/components/agenda/linha-do-agora';
import { useArrasteDeHorario } from '@/hooks/use-arraste-de-horario';
import { faixaDoDia, faixas } from '@/lib/agenda';
import { hojeIso } from '@/lib/datas';
import type { AgendaDoDiaData, BarbeiroNaAgendaData } from '@/types';

/**
 * Grade do dia: horários nas linhas, um barbeiro por coluna; cabeçalho e horas ficam fixos ao rolar.
 * Quem marca arrasta um cliente para outra vaga para remarcar. Com soOBarbeiro, só a coluna dele
 * (o celular mostra um barbeiro por vez), na mesma cor da grade inteira.
 */
export default function GradeDaAgenda({
    agenda,
    podeMarcarNa,
    aoMarcar,
    soOBarbeiro = null,
}: {
    agenda: AgendaDoDiaData;
    podeMarcarNa: (barbeiroId: string) => boolean;
    soOBarbeiro?: string | null;
    aoMarcar: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
}) {
    const arraste = useArrasteDeHorario(agenda.data);
    const faixa = faixaDoDia(agenda.barbeiros);

    if (faixa === null) {
        return (
            <div className="bg-card text-muted-foreground rounded-xl border p-10 text-center text-sm">
                😴 Ninguém atende neste dia.
            </div>
        );
    }

    const linhas = faixas(faixa.inicio, faixa.fim);
    const barbeiros = agenda.barbeiros.filter(
        (b) => soOBarbeiro === null || b.id === soOBarbeiro,
    );
    const cores = barbeiros.map((b) => agenda.barbeiros.indexOf(b));

    return (
        <div className="bg-card max-h-[calc(100svh-19rem)] min-h-80 overflow-auto rounded-xl border">
            <div
                className="grid min-w-max text-sm"
                style={{
                    gridTemplateColumns: `3.5rem repeat(${barbeiros.length}, minmax(9.5rem, 1fr))`,
                    gridTemplateRows: `auto repeat(${linhas.length}, 2rem)`,
                }}
            >
                <CabecalhoDaGrade barbeiros={barbeiros} cores={cores} />

                <HorasDaGrade linhas={linhas} />

                {barbeiros.map((barbeiro, i) => (
                    <ColunaDaAgenda
                        key={barbeiro.id}
                        barbeiro={barbeiro}
                        dia={agenda.data}
                        coluna={i + 2}
                        cor={cores[i]}
                        linhas={linhas}
                        horarios={agenda.horarios.filter(
                            (h) => h.profissionalId === barbeiro.id,
                        )}
                        podeMarcar={podeMarcarNa(barbeiro.id)}
                        aoMarcar={aoMarcar}
                        arraste={arraste}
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
