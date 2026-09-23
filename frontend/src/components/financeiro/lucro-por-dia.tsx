import {
    CartaoDeGrafico,
    EixoDosDias,
    Legenda,
} from '@/components/financeiro/pecas-do-grafico';
import { diaParado, maiorDistancia } from '@/lib/financeiro';
import { formatarCentavos } from '@/lib/formato';
import { alturaDaBarra, desempenho, diaEMes } from '@/lib/graficos';
import type { DiaDoFinanceiroData } from '@/types';

const METADE = 70;

function cor(dia: DiaDoFinanceiroData): string {
    if (diaParado(dia) || dia.lucroCentavos === 0) {
        return desempenho.parado;
    }

    return dia.lucroCentavos > 0 ? desempenho.bateu : desempenho.abaixo;
}

/** O lucro do dia: acima da linha do zero em verde, abaixo em vermelho. */
function ColunaDoDia({
    dia,
    regua,
}: {
    dia: DiaDoFinanceiroData;
    regua: number;
}) {
    const altura = alturaDaBarra(Math.abs(dia.lucroCentavos), regua, METADE);
    const positivo = dia.lucroCentavos >= 0;

    return (
        <div
            className="flex flex-1 flex-col"
            title={`${diaEMes(dia.data)}: ${positivo ? 'lucro' : 'prejuízo'} de ${formatarCentavos(Math.abs(dia.lucroCentavos))}`}
        >
            <div className="flex items-end" style={{ height: METADE }}>
                {positivo && (
                    <div
                        className="w-full rounded-t"
                        style={{ height: altura, background: cor(dia) }}
                    />
                )}
            </div>
            <div className="bg-border h-px" />
            <div className="flex items-start" style={{ height: METADE }}>
                {!positivo && (
                    <div
                        className="w-full rounded-b"
                        style={{ height: altura, background: cor(dia) }}
                    />
                )}
            </div>
        </div>
    );
}

/** Lucro de cada dia (serviços + vendas − comissões − saídas), com os dias no vermelho abaixo do zero. */
export default function LucroPorDia({ dias }: { dias: DiaDoFinanceiroData[] }) {
    const regua = maiorDistancia(dias.map((dia) => dia.lucroCentavos));
    const noVermelho = dias.filter((dia) => dia.lucroCentavos < 0).length;

    return (
        <CartaoDeGrafico
            titulo="Lucro por dia"
            contexto={
                noVermelho === 0
                    ? 'nenhum dia no vermelho'
                    : `${noVermelho} ${noVermelho === 1 ? 'dia' : 'dias'} no vermelho`
            }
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
                    { cor: desempenho.bateu, texto: '▲ lucro' },
                    { cor: desempenho.abaixo, texto: '▼ prejuízo' },
                    { cor: desempenho.parado, texto: 'sem movimento' },
                ]}
            />
        </CartaoDeGrafico>
    );
}
