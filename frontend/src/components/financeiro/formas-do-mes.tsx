import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { formatarCentavos } from '@/lib/formato';
import { corDaForma, nomeDaForma } from '@/lib/graficos';
import type { EntradaPorFormaData } from '@/types';

/** Como o dinheiro do mês entrou: Pix, dinheiro e cartão, com a parte de cada um no total. */
export default function FormasDoMes({
    entradas,
    totalCentavos,
}: {
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
}) {
    return (
        <CartaoDeGrafico
            titulo="Como pagaram no mês"
            contexto={formatarCentavos(totalCentavos)}
            vazio={totalCentavos === 0 ? 'Nada entrou neste mês.' : null}
        >
            <ul className="flex flex-col gap-3">
                {entradas.map((entrada) => (
                    <BarraDeitada
                        key={entrada.forma}
                        rotulo={nomeDaForma[entrada.forma] ?? entrada.forma}
                        valor={formatarCentavos(entrada.totalCentavos)}
                        detalhe={
                            totalCentavos > 0
                                ? `${Math.round((entrada.totalCentavos / totalCentavos) * 100)}%`
                                : undefined
                        }
                        parte={entrada.totalCentavos}
                        regua={totalCentavos}
                        cor={corDaForma[entrada.forma] ?? '#8a8880'}
                    />
                ))}
            </ul>
        </CartaoDeGrafico>
    );
}
