import { diaEMes } from '@/lib/planos';
import { cn } from '@/lib/utils';
import type { LinhaDoPlanoData } from '@/types';

/**
 * Uma fileira de quadradinhos: cada vinda preenche um com o dia e quem atendeu; os vazios mostram
 * o número do atendimento que ainda falta.
 */
export default function FileiraDoPlano({ linha }: { linha: LinhaDoPlanoData }) {
    const quadradinhos = Array.from({ length: linha.total }, (_, i) => ({
        numero: i + 1,
        uso: linha.usos[i] ?? null,
    }));

    return (
        <div className="grid gap-1.5">
            <span className="text-muted-foreground text-xs font-medium">
                {linha.servico} · {linha.usos.length} de {linha.total}
            </span>
            <ol className="grid grid-cols-4 gap-2">
                {quadradinhos.map(({ numero, uso }) => (
                    <li
                        key={numero}
                        className={cn(
                            'flex h-14 flex-col items-center justify-center rounded-lg border text-center',
                            uso === null
                                ? 'text-muted-foreground border-dashed'
                                : 'border-emerald-500/60 bg-emerald-50 dark:bg-emerald-950/40',
                        )}
                        aria-label={
                            uso === null
                                ? `Atendimento ${numero}: ainda não veio`
                                : `Atendimento ${numero}: ${diaEMes(uso.data)}`
                        }
                    >
                        {uso === null ? (
                            <span className="text-sm">{numero}º</span>
                        ) : (
                            <>
                                <span className="text-sm font-semibold tabular-nums">
                                    ✓ {diaEMes(uso.data)}
                                </span>
                                {uso.barbeiro !== null && (
                                    <span className="text-muted-foreground max-w-full truncate px-1 text-[11px]">
                                        {uso.barbeiro}
                                    </span>
                                )}
                            </>
                        )}
                    </li>
                ))}
            </ol>
        </div>
    );
}
