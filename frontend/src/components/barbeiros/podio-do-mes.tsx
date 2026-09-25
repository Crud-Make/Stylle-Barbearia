import BarraDoRanking from '@/components/barbeiros/barra-do-ranking';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { medalha } from '@/lib/ranking';
import { cn } from '@/lib/utils';
import type { PosicaoNoRankingData } from '@/types';

/**
 * Um pódio do mês: os barbeiros do primeiro para o último, com a medalha, o número que os pôs ali
 * e uma barra na régua do líder. Quem está em 1º ganha fundo e barra dourados; valor nulo (R$ que
 * não pode ser visto) não aparece, nem a barra dele.
 */
export default function PodioDoMes({
    titulo,
    descricao,
    posicoes,
    formatar,
}: {
    titulo: string;
    descricao: string;
    posicoes: PosicaoNoRankingData[];
    formatar: (valor: number) => string;
}) {
    const maior = Math.max(0, ...posicoes.map((p) => p.valor ?? 0));

    return (
        <section className="bg-card flex flex-col gap-4 rounded-xl border p-5 shadow-sm">
            <div className="flex flex-col gap-0.5">
                <h3 className="font-semibold">{titulo}</h3>
                <p className="text-muted-foreground text-sm">{descricao}</p>
            </div>
            <ol className="flex flex-col gap-2">
                {posicoes.map((p) => (
                    <li
                        key={p.id}
                        className={cn(
                            'flex flex-col gap-1.5 rounded-lg border px-3 py-2',
                            p.posicao === 1 && (p.valor ?? 1) > 0
                                ? 'border-amber-500/40 bg-amber-500/10 dark:border-amber-400/30 dark:bg-amber-400/10'
                                : 'border-transparent',
                        )}
                    >
                        <div className="flex items-center gap-3">
                            <span
                                className="w-8 shrink-0 text-center text-xl tabular-nums"
                                aria-label={`${p.posicao}º lugar`}
                            >
                                {medalha(p.posicao)}
                            </span>
                            <FotoDoProfissional
                                nome={p.nome}
                                fotoUrl={p.fotoUrl}
                                className="size-9"
                                classeDasIniciais="text-xs font-semibold"
                            />
                            <span className="min-w-0 flex-1 truncate font-medium">
                                {p.nome}
                            </span>
                            {p.valor !== null && (
                                <span className="shrink-0 font-semibold tabular-nums">
                                    {formatar(p.valor)}
                                </span>
                            )}
                        </div>
                        {p.valor !== null && (
                            <BarraDoRanking
                                valor={p.valor}
                                maior={maior}
                                lider={p.posicao === 1}
                            />
                        )}
                    </li>
                ))}
            </ol>
        </section>
    );
}
