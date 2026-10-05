import ProgressoDaMeta from '@/components/painel/progresso-da-meta';
import { textosDaFaixa } from '@/lib/meu-painel';
import type { FaixaDeComissaoData, ProgressoDaMetaData } from '@/types';

/** Barra até a próxima faixa: cheia na faixa mais alta. */
function BarraDaFaixa({ faixa }: { faixa: FaixaDeComissaoData }) {
    const alvo = faixa.atendimentos + (faixa.faltam ?? 0);
    const percentual =
        faixa.faltam === null || alvo === 0
            ? 100
            : Math.round((faixa.atendimentos / alvo) * 100);

    return (
        <div
            className="bg-border h-2 overflow-hidden rounded-full"
            role="progressbar"
            aria-label="Caminho até a próxima faixa"
            aria-valuemin={0}
            aria-valuemax={100}
            aria-valuenow={percentual}
        >
            <div
                className="h-2 rounded-full bg-amber-500"
                style={{ width: `${percentual}%` }}
            />
        </div>
    );
}

/** Em que faixa de comissão o barbeiro está, quanto falta para a próxima e a meta dele. */
export default function FaixaEMeta({
    faixa,
    meta,
}: {
    faixa: FaixaDeComissaoData | null;
    meta: ProgressoDaMetaData | null;
}) {
    const textos = faixa === null ? null : textosDaFaixa(faixa);

    return (
        <section
            className="grid gap-3 md:grid-cols-2"
            aria-label="Faixa e meta"
        >
            <div className="bg-card flex flex-col gap-3 rounded-xl border p-6 shadow-sm">
                <span className="text-muted-foreground text-sm">
                    📈 Faixa de comissão
                </span>
                {faixa === null || textos === null ? (
                    <p className="text-muted-foreground text-sm">
                        Sem regra de comissão: fale com o dono.
                    </p>
                ) : (
                    <>
                        <span className="text-lg font-semibold">
                            {textos.atual}
                        </span>
                        <BarraDaFaixa faixa={faixa} />
                        <span className="text-muted-foreground text-sm">
                            {textos.proxima}
                        </span>
                    </>
                )}
            </div>
            <div className="bg-card flex flex-col gap-3 rounded-xl border p-6 shadow-sm">
                <span className="text-muted-foreground text-sm">
                    🎯 Minha meta
                </span>
                <ProgressoDaMeta
                    progresso={meta}
                    semMeta="Sem meta individual cadastrada."
                />
            </div>
        </section>
    );
}
