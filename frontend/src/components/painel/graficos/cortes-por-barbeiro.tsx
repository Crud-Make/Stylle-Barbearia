import { desempenho, larguraDaParte, noRitmo } from '@/lib/graficos';
import type { CartaoNaTela } from '@/types/painel';

/**
 * Quem está perto da meta: uma barra por barbeiro, com uma marca preta onde a meta cai. Todos na
 * mesma régua (a maior meta da equipe), senão as barras não se comparam entre si.
 */
export default function CortesPorBarbeiro({
    barbeiros,
}: {
    barbeiros: CartaoNaTela[];
}) {
    const comMeta = barbeiros.filter((b) => b.progresso !== null);
    const regua = Math.max(
        ...comMeta.map((b) =>
            Math.max(b.progresso?.meta ?? 0, b.progresso?.realizados ?? 0),
        ),
        1,
    );

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-5 shadow-sm">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <h3 className="font-semibold">Cortes por barbeiro</h3>
                <span className="text-muted-foreground text-xs">
                    marca preta = meta · verde no ritmo, vermelho atrasado
                </span>
            </div>

            {comMeta.length === 0 ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    Nenhuma meta cadastrada ainda. Defina uma no lápis do cartão
                    de cada barbeiro.
                </p>
            ) : (
                <ul className="flex flex-col gap-4">
                    {comMeta.map((barbeiro) => (
                        <li key={barbeiro.id} className="flex flex-col gap-1.5">
                            <div className="flex items-baseline gap-2">
                                <span className="text-sm font-semibold">
                                    {barbeiro.nome}
                                </span>
                                <span className="text-muted-foreground grow text-xs">
                                    meta {barbeiro.progresso?.meta} por{' '}
                                    {barbeiro.progresso?.periodo === 'semanal'
                                        ? 'semana'
                                        : 'mês'}
                                </span>
                                <span className="text-muted-foreground text-sm tabular-nums">
                                    {barbeiro.progresso?.realizados} /{' '}
                                    {barbeiro.progresso?.meta}
                                </span>
                            </div>
                            <div className="bg-muted relative h-4 rounded-full">
                                <div
                                    className="h-4 rounded-full"
                                    style={{
                                        width: larguraDaParte(
                                            barbeiro.progresso?.realizados ?? 0,
                                            regua,
                                        ),
                                        background: noRitmo(barbeiro.progresso)
                                            ? desempenho.bateu
                                            : desempenho.abaixo,
                                    }}
                                />
                                <span
                                    aria-hidden="true"
                                    className="bg-foreground absolute -top-1 -bottom-1 w-0.5 rounded-full"
                                    style={{
                                        left: larguraDaParte(
                                            barbeiro.progresso?.meta ?? 0,
                                            regua,
                                        ),
                                    }}
                                />
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
