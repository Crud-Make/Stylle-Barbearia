import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { formatarCentavos } from '@/lib/formato';
import { desempenho } from '@/lib/graficos';
import type { BarbeiroDoMesData } from '@/types';

/** Quanto cada barbeiro faturou em serviços no mês, de quem mais para quem menos. */
export default function FaturadoPorBarbeiro({
    barbeiros,
}: {
    barbeiros: BarbeiroDoMesData[];
}) {
    const comCortes = barbeiros
        .filter((b) => b.cortes > 0)
        .sort((a, b) => (b.faturadoCentavos ?? 0) - (a.faturadoCentavos ?? 0));
    const maior = comCortes[0]?.faturadoCentavos ?? 0;

    return (
        <CartaoDeGrafico
            titulo="Faturado por barbeiro"
            contexto="serviços, sem a caixinha"
            vazio={comCortes.length === 0 ? 'Nenhum corte neste mês.' : null}
        >
            <ul className="flex flex-col gap-3">
                {comCortes.map((barbeiro) => (
                    <BarraDeitada
                        key={barbeiro.id}
                        rotulo={barbeiro.nome}
                        valor={formatarCentavos(barbeiro.faturadoCentavos ?? 0)}
                        detalhe={`${barbeiro.cortes} cortes`}
                        parte={barbeiro.faturadoCentavos ?? 0}
                        regua={maior}
                        cor={desempenho.bateu}
                    />
                ))}
            </ul>
        </CartaoDeGrafico>
    );
}
