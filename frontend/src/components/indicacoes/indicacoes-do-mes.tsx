import ApagarIndicacao from '@/components/indicacoes/apagar-indicacao';
import { formatarDiaMes } from '@/lib/datas';
import type { IndicacaoDoMesData } from '@/types';

/** As indicações do mês, da mais nova para a mais antiga; o dono vê a lixeira em cada uma. */
export default function IndicacoesDoMes({
    indicacoes,
    podeApagar,
}: {
    indicacoes: IndicacaoDoMesData[];
    podeApagar: boolean;
}) {
    if (indicacoes.length === 0) {
        return null;
    }

    return (
        <details className="bg-card rounded-xl border shadow-sm">
            <summary className="cursor-pointer px-4 py-3 text-sm font-medium">
                Indicações do mês ({indicacoes.length})
            </summary>
            <ul className="divide-y border-t text-sm">
                {indicacoes.map((indicacao) => (
                    <li
                        key={indicacao.id}
                        className="flex items-center justify-between gap-3 px-4 py-2"
                    >
                        <span className="min-w-0 truncate">
                            <span className="font-medium">
                                {indicacao.clienteNome}
                            </span>{' '}
                            indicou {indicacao.indicadoNome}
                        </span>
                        <span className="flex shrink-0 items-center gap-2">
                            <span className="text-muted-foreground">
                                {formatarDiaMes(indicacao.data)}
                            </span>
                            {podeApagar && (
                                <ApagarIndicacao indicacao={indicacao} />
                            )}
                        </span>
                    </li>
                ))}
            </ul>
        </details>
    );
}
