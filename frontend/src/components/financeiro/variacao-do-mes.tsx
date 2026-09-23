import { corDeEntrada, corDeSaida } from '@/lib/cores';
import { mesDaComparacao, variacao } from '@/lib/financeiro';
import { cn } from '@/lib/utils';
import type { ComparacaoDoMesData } from '@/types';

/**
 * "▲ 12% sobre agosto (até 16/08)": verde quando subiu, vermelho quando caiu. A seta repete a
 * cor, para quem não distingue verde de vermelho. Sem base para comparar, não mostra nada.
 */
export default function VariacaoDoMes({
    atual,
    anterior,
    comparacao,
}: {
    atual: number;
    anterior: number;
    comparacao: ComparacaoDoMesData;
}) {
    const percentual = variacao(atual, anterior);

    if (percentual === null) {
        return null;
    }

    return (
        <span className="text-sm">
            <span
                className={cn(
                    'font-semibold tabular-nums',
                    percentual >= 0 ? corDeEntrada : corDeSaida,
                )}
            >
                {percentual >= 0 ? '▲' : '▼'} {Math.abs(percentual)}%
            </span>{' '}
            <span className="text-muted-foreground">
                sobre {mesDaComparacao(comparacao.mes, comparacao.ateODia)}
            </span>
        </span>
    );
}
