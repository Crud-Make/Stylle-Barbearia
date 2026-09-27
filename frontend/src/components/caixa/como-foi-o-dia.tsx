import { corDeEntrada } from '@/lib/cores';
import {
    contraASemanaPassada,
    recordeDoDia,
    sequenciaDoDia,
    situacaoDaMeta,
} from '@/lib/como-foi-o-dia';
import { formatarCentavos } from '@/lib/formato';
import type { ComoFoiODiaData } from '@/types';

/** Placar do dia fechado: atendimentos e faturado em destaque, e as conquistas que o dia teve. */
export default function ComoFoiODia({ dia }: { dia: ComoFoiODiaData }) {
    const conquistas = [
        recordeDoDia(dia),
        sequenciaDoDia(dia.sequencia),
        contraASemanaPassada(dia.diferencaParaSemanaPassada, dia.data),
        situacaoDaMeta(dia),
    ].filter((frase): frase is string => frase !== null);

    return (
        <section
            aria-label="Como foi o dia"
            className="flex flex-col gap-4 rounded-xl border border-emerald-500/30 bg-emerald-500/5 p-6 shadow-sm dark:border-emerald-400/25 dark:bg-emerald-400/5"
        >
            <h2 className="text-muted-foreground text-sm font-medium">
                🔥 Como foi o dia
            </h2>

            <div className="flex flex-wrap items-baseline gap-x-4 gap-y-1">
                <span className="text-5xl leading-[52px] font-semibold tracking-tighter">
                    {dia.atendimentos}{' '}
                    {dia.atendimentos === 1 ? 'atendimento' : 'atendimentos'}
                </span>
                <span
                    className={`text-2xl font-semibold tracking-tight ${corDeEntrada}`}
                >
                    {formatarCentavos(dia.faturamentoCentavos)}
                </span>
            </div>

            {conquistas.length > 0 && (
                <ul className="flex flex-wrap gap-2">
                    {conquistas.map((frase) => (
                        <li
                            key={frase}
                            className="bg-background rounded-full border px-3 py-1 text-sm"
                        >
                            {frase}
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
}
