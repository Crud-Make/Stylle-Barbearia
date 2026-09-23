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
 * O dia em duas barras na mesma régua: verde o que entrou, vermelho o que saiu, e o resultado
 * embaixo. O dono vê o lucro (faturamento − comissões − saídas); a equipe, o saldo do caixa
 * (entradas com caixinha − saídas).
 */
export default function EntrouESaiuDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const dono = caixa.lucroCentavos !== null;
    const entrou = dono ? caixa.faturamentoCentavos : caixa.totalCentavos;
    const saiu = caixa.totalSaidasCentavos + (caixa.comissoesCentavos ?? 0);
    const resultado = caixa.lucroCentavos ?? caixa.saldoDoDiaCentavos;
    const regua = Math.max(entrou, saiu);

    return (
        <CartaoDeGrafico
            titulo="Entrou e saiu hoje"
            vazio={regua === 0 ? 'Nada lançado ainda.' : null}
        >
            <ul className="flex flex-col gap-3">
                <BarraDeitada
                    rotulo="▲ Entrou"
                    detalhe={dono ? 'serviços e vendas' : 'com a caixinha'}
                    valor={formatarCentavos(entrou)}
                    parte={entrou}
                    regua={regua}
                    cor={desempenho.bateu}
                />
                <BarraDeitada
                    rotulo="▼ Saiu"
                    detalhe={dono ? 'comissões e saídas' : 'saídas do caixa'}
                    valor={formatarCentavos(saiu)}
                    parte={saiu}
                    regua={regua}
                    cor={desempenho.abaixo}
                />
            </ul>
            <div className="flex items-baseline justify-between border-t pt-3">
                <span className="text-sm font-medium">
                    {dono ? 'Lucro do dia' : 'Saldo do dia'}
                </span>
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
