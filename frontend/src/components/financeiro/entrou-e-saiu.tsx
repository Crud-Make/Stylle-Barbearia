import {
    CartaoDeGrafico,
    EixoDosDias,
    Legenda,
} from '@/components/financeiro/pecas-do-grafico';
import { maiorDistancia, saiuNoDia } from '@/lib/financeiro';
import { formatarCentavos } from '@/lib/formato';
import { alturaDaBarra, desempenho, diaEMes } from '@/lib/graficos';
import type { DiaDoFinanceiroData } from '@/types';

const METADE = 80;

/** Uma coluna do dia: a barra verde sobe do meio (entrou) e a vermelha desce (saiu). */
function ColunaDoDia({
    dia,
    regua,
}: {
    dia: DiaDoFinanceiroData;
    regua: number;
}) {
    const saiu = saiuNoDia(dia);

    return (
        <div
            className="flex flex-1 flex-col"
            title={`${diaEMes(dia.data)}: entrou ${formatarCentavos(dia.entradasCentavos)}, saiu ${formatarCentavos(saiu)}`}
        >
            <div className="flex items-end" style={{ height: METADE }}>
                {dia.entradasCentavos > 0 && (
                    <div
                        className="w-full rounded-t"
                        style={{
                            height: alturaDaBarra(
                                dia.entradasCentavos,
                                regua,
                                METADE,
                            ),
                            background: desempenho.bateu,
                        }}
                    />
                )}
            </div>
            <div className="bg-border h-px" />
            <div className="flex items-start" style={{ height: METADE }}>
                {saiu > 0 && (
                    <div
                        className="w-full rounded-b"
                        style={{
                            height: alturaDaBarra(saiu, regua, METADE),
                            background: desempenho.abaixo,
                        }}
                    />
                )}
            </div>
        </div>
    );
}

/**
 * Entrou × saiu em cada dia do mês, na mesma régua: verde para cima (entradas), vermelho para
 * baixo (comissões + saídas do caixa). A direção repete a cor, para quem não distingue as duas.
 */
export default function EntrouESaiu({ dias }: { dias: DiaDoFinanceiroData[] }) {
    const regua = maiorDistancia(
        dias.flatMap((dia) => [dia.entradasCentavos, saiuNoDia(dia)]),
    );

    return (
        <CartaoDeGrafico
            titulo="Entrou e saiu por dia"
            contexto="passe o dedo ou o mouse na barra para ver o valor"
            vazio={regua === 0 ? 'Nada lançado no caixa neste mês.' : null}
        >
            <div className="flex gap-0.5 sm:gap-1">
                {dias.map((dia) => (
                    <ColunaDoDia key={dia.data} dia={dia} regua={regua} />
                ))}
            </div>
            <EixoDosDias datas={dias.map((dia) => dia.data)} />
            <Legenda
                itens={[
                    { cor: desempenho.bateu, texto: '▲ entrou' },
                    {
                        cor: desempenho.abaixo,
                        texto: '▼ saiu (comissões e saídas)',
                    },
                ]}
            />
        </CartaoDeGrafico>
    );
}
