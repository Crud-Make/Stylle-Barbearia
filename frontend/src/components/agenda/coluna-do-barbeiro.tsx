import CartaoDoHorario from '@/components/agenda/cartao-do-horario';
import FaixaDaColuna from '@/components/agenda/faixa-da-coluna';
import { ALTURA_DA_FAIXA, PASSO_MIN, posicaoNaGrade } from '@/lib/agenda';
import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

/** Coluna de um barbeiro: faixas de 30 min, almoço, fora da jornada e os horários marcados. */
export default function ColunaDoBarbeiro({
    barbeiro,
    linhas,
    horarios,
    agora,
    podeMarcar,
    aoEscolherVaga,
    aoAbrirHorario,
}: {
    barbeiro: BarbeiroNaAgendaData;
    linhas: number[];
    horarios: HorarioMarcadoData[];
    agora: number | null;
    podeMarcar: boolean;
    aoEscolherVaga: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
    aoAbrirHorario: (horario: HorarioMarcadoData) => void;
}) {
    const inicio = linhas[0];
    const almoco =
        barbeiro.almocoInicio && barbeiro.almocoFim
            ? posicaoNaGrade(inicio, barbeiro.almocoInicio, barbeiro.almocoFim)
            : null;

    return (
        <div
            className="relative border-l"
            style={{ height: linhas.length * ALTURA_DA_FAIXA }}
        >
            {linhas.map((minuto, i) => (
                <FaixaDaColuna
                    key={minuto}
                    barbeiro={barbeiro}
                    minuto={minuto}
                    posicao={i}
                    podeMarcar={podeMarcar}
                    aoEscolherVaga={aoEscolherVaga}
                />
            ))}

            {almoco && (
                <div
                    style={almoco}
                    className="text-muted-foreground bg-muted/70 absolute inset-x-0 flex items-center justify-center text-xs font-medium tracking-wide uppercase"
                >
                    Almoço
                </div>
            )}

            {agora !== null &&
                agora >= inicio &&
                agora < inicio + linhas.length * PASSO_MIN && (
                    <div
                        aria-hidden
                        style={{
                            top:
                                ((agora - inicio) * ALTURA_DA_FAIXA) /
                                PASSO_MIN,
                        }}
                        className="bg-destructive pointer-events-none absolute inset-x-0 z-20 h-0.5"
                    />
                )}

            {horarios.map((horario) => (
                <CartaoDoHorario
                    key={horario.id}
                    horario={horario}
                    inicioDaGrade={inicio}
                    aoAbrir={aoAbrirHorario}
                />
            ))}
        </div>
    );
}
