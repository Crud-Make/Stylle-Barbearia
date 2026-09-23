import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { formatarCentavos } from '@/lib/formato';
import { corDaForma, nomeDaForma } from '@/lib/graficos';
import type { EntradaPorFormaData } from '@/types';

/** Como o dinheiro entrou (no mês ou no dia): Pix, dinheiro e cartão, com a parte de cada um. */
export default function FormasDoMes({
    entradas,
    totalCentavos,
    titulo = 'Como pagaram no mês',
    vazio = 'Nada entrou neste mês.',
}: {
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
    titulo?: string;
    vazio?: string;
}) {
    return (
        <CartaoDeGrafico
            titulo={titulo}
            contexto={formatarCentavos(totalCentavos)}
            vazio={totalCentavos === 0 ? vazio : null}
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
