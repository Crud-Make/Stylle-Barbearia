import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { formatarCentavos, nomesDeCategoriaDespesa } from '@/lib/formato';
import { desempenho } from '@/lib/graficos';
import type { CategoriaDespesa, SaidaPorCategoriaData } from '@/types';

/** Para onde foi o dinheiro: comissões da equipe e as saídas do caixa por categoria, em vermelho. */
export default function SaidasPorCategoria({
    saidas,
    comissoesCentavos,
}: {
    saidas: SaidaPorCategoriaData[];
    comissoesCentavos: number;
}) {
    const linhas = [
        ...(comissoesCentavos > 0
            ? [{ nome: 'Comissões', totalCentavos: comissoesCentavos }]
            : []),
        ...saidas.map((saida) => ({
            nome: nomesDeCategoriaDespesa[saida.categoria as CategoriaDespesa],
            totalCentavos: saida.totalCentavos,
        })),
    ].sort((a, b) => b.totalCentavos - a.totalCentavos);
    const total = linhas.reduce((soma, l) => soma + l.totalCentavos, 0);
    const maior = linhas[0]?.totalCentavos ?? 0;

    return (
        <CartaoDeGrafico
            titulo="Para onde foi o dinheiro"
            contexto={formatarCentavos(total)}
            vazio={total === 0 ? 'Nenhuma saída neste mês.' : null}
        >
            <ul className="flex flex-col gap-3">
                {linhas.map((linha) => (
                    <BarraDeitada
                        key={linha.nome}
                        rotulo={linha.nome}
                        valor={formatarCentavos(linha.totalCentavos)}
                        parte={linha.totalCentavos}
                        regua={maior}
                        cor={desempenho.abaixo}
                    />
                ))}
            </ul>
        </CartaoDeGrafico>
    );
}
