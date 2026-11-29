import CelulaDaAgenda from '@/components/agenda/celula-da-agenda';
import HorarioNaGrade from '@/components/agenda/horario-na-grade';
import type { ArrasteDeHorario } from '@/hooks/use-arraste-de-horario';
import {
    horariosVisiveis,
    lugarNaGrade,
    paraHora,
    situacaoDaFaixa,
} from '@/lib/agenda';
import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

/**
 * Células de um barbeiro na grade (linha 1 é o cabeçalho): os horários marcados ocupam as faixas
 * que cobrem e o resto vira vaga ou fora da jornada. Durante o arraste, as faixas embaixo
 * do horário arrastado também aparecem, para dar para escorregá-lo por cima dele mesmo.
 */
export default function ColunaDaAgenda({
    barbeiro,
    dia,
    coluna,
    cor,
    linhas,
    horarios,
    podeMarcar,
    aoMarcar,
    arraste,
}: {
    barbeiro: BarbeiroNaAgendaData;
    /** Dia da grade ("2026-12-05"), para a mensagem do WhatsApp. */
    dia: string;
    coluna: number;
    cor: number;
    linhas: number[];
    horarios: HorarioMarcadoData[];
    podeMarcar: boolean;
    aoMarcar: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
    arraste: ArrasteDeHorario;
}) {
    const visiveis = horariosVisiveis(horarios).map((horario) => ({
        horario,
        ...lugarNaGrade(linhas[0], horario),
    }));
    const cobertas = new Set(
        visiveis
            .filter((v) => v.horario.id !== arraste.arrastando)
            .flatMap((v) =>
                Array.from({ length: v.faixas }, (_, i) => v.linha + i),
            ),
    );

    return (
        <>
            {linhas.map((minuto, i) => {
                if (cobertas.has(i)) {
                    return null;
                }

                const situacao = situacaoDaFaixa(barbeiro, minuto);
                const hora = paraHora(minuto);

                return (
                    <CelulaDaAgenda
                        key={minuto}
                        situacao={situacao}
                        hora={hora}
                        barbeiro={barbeiro.nome}
                        linha={i + 2}
                        coluna={coluna}
                        aoMarcar={
                            podeMarcar
                                ? () => aoMarcar(barbeiro, hora)
                                : undefined
                        }
                        aoSoltar={
                            podeMarcar
                                ? (id) => arraste.soltar(id, barbeiro.id, hora)
                                : undefined
                        }
                    />
                );
            })}
            {visiveis.map((v) => (
                <HorarioNaGrade
                    key={v.horario.id}
                    horario={v.horario}
                    dia={dia}
                    barbeiro={barbeiro.nome}
                    linha={v.linha + 2}
                    faixas={v.faixas}
                    coluna={coluna}
                    cor={cor}
                    podeMarcar={podeMarcar}
                    arraste={arraste}
                />
            ))}
        </>
    );
}
