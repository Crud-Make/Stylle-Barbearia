import CelulaDaAgenda from '@/components/agenda/celula-da-agenda';
import HorarioNaGrade from '@/components/agenda/horario-na-grade';
import {
    horariosVisiveis,
    lugarNaGrade,
    paraHora,
    situacaoDaFaixa,
} from '@/lib/agenda';
import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

/**
 * Células de um barbeiro na grade (linha 1 é o cabeçalho): os horários marcados ocupam as faixas
 * que cobrem e o resto vira vaga, almoço ou fora da jornada.
 */
export default function ColunaDaAgenda({
    barbeiro,
    coluna,
    linhas,
    horarios,
    podeMarcar,
    aoMarcar,
}: {
    barbeiro: BarbeiroNaAgendaData;
    coluna: number;
    linhas: number[];
    horarios: HorarioMarcadoData[];
    podeMarcar: boolean;
    aoMarcar: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
}) {
    const visiveis = horariosVisiveis(horarios).map((horario) => ({
        horario,
        ...lugarNaGrade(linhas[0], horario),
    }));
    const cobertas = new Set(
        visiveis.flatMap((v) =>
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
                        mostrarRotulo={hora === barbeiro.almocoInicio}
                        aoMarcar={
                            podeMarcar
                                ? () => aoMarcar(barbeiro, hora)
                                : undefined
                        }
                    />
                );
            })}
            {visiveis.map((v) => (
                <HorarioNaGrade
                    key={v.horario.id}
                    horario={v.horario}
                    linha={v.linha + 2}
                    faixas={v.faixas}
                    coluna={coluna}
                    podeMarcar={podeMarcar}
                />
            ))}
        </>
    );
}
