import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import SeletorDeDia from '@/components/seletor-de-dia';
import { formatarDiaMes } from '@/lib/datas';

/**
 * Para o dono: escolher o dia do caixa (até hoje) e, num dia passado, o aviso de que os lançamentos
 * vão para aquele dia, sem hora e sem venda de bebida.
 */
export default function DiaDoCaixa({
    data,
    ehHoje,
}: {
    data: string;
    ehHoje: boolean;
}) {
    return (
        <div className="flex flex-col gap-3">
            <SeletorDeDia
                data={data}
                ateHoje
                url={(iso) =>
                    CaixaController.index.url({ query: { data: iso } })
                }
            />
            {!ehHoje && (
                <p className="rounded-lg border border-amber-500/50 bg-amber-100 px-4 py-2.5 text-sm text-amber-900 dark:bg-amber-950 dark:text-amber-300">
                    ⚠️ Lançando no caixa de{' '}
                    <strong>{formatarDiaMes(data)}</strong> (dia passado). Tudo
                    entra com essa data e sem hora; bebida do expositor só no
                    caixa de hoje.
                </p>
            )}
        </div>
    );
}
