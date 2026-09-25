import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { desempenho } from '@/lib/graficos';
import { cn } from '@/lib/utils';
import type { CaixaDoDiaData } from '@/types';

/**
 * O dia em duas barras na mesma régua: verde o que entrou, vermelho o que saiu, e embaixo o saldo
 * do caixa (entradas com caixinha − saídas). O lucro fica no Financeiro.
 */
export default function EntrouESaiuDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const entrou = caixa.totalCentavos;
    const saiu = caixa.totalSaidasCentavos;
    const resultado = caixa.saldoDoDiaCentavos;
    const regua = Math.max(entrou, saiu);

    return (
        <CartaoDeGrafico
            titulo="Entrou e saiu hoje"
            vazio={regua === 0 ? 'Nada lançado ainda.' : null}
        >
            <ul className="flex flex-col gap-3">
                <BarraDeitada
                    rotulo="▲ Entrou"
                    detalhe="com a caixinha"
                    valor={formatarCentavos(entrou)}
                    parte={entrou}
                    regua={regua}
                    cor={desempenho.bateu}
                />
                <BarraDeitada
                    rotulo="▼ Saiu"
                    detalhe="saídas do caixa"
                    valor={formatarCentavos(saiu)}
                    parte={saiu}
                    regua={regua}
                    cor={desempenho.abaixo}
                />
            </ul>
            <div className="flex items-baseline justify-between border-t pt-3">
                <span className="text-sm font-medium">Saldo do dia</span>
                <span
                    className={cn(
                        'text-2xl font-semibold tabular-nums',
                        corDoSaldo(resultado),
                    )}
                >
                    {formatarCentavos(resultado)}
                </span>
            </div>
        </CartaoDeGrafico>
    );
}
