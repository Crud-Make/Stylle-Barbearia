import { Link } from '@inertiajs/react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import { hojeIso, partesDoDia } from '@/lib/datas';
import { cn } from '@/lib/utils';
import type { DiaDaSemanaData } from '@/types';

function resumo(dia: DiaDaSemanaData): string {
    if (dia.marcados > 0) {
        return `${dia.marcados} ${dia.marcados === 1 ? 'cliente' : 'clientes'}`;
    }

    return dia.atende ? 'Livre' : 'Fechado';
}

/** Semana do dia aberto, de segunda a domingo, com os clientes de cada dia; clicar abre o dia. */
export default function SemanaDaAgenda({
    semana,
    data,
}: {
    semana: DiaDaSemanaData[];
    data: string;
}) {
    const hoje = hojeIso();

    return (
        <nav
            aria-label="Dias da semana"
            className="grid grid-cols-7 gap-1 sm:gap-2"
        >
            {semana.map((dia) => {
                const { semana: nome, dia: numero } = partesDoDia(dia.data);
                const aberto = dia.data === data;

                return (
                    <Link
                        key={dia.data}
                        href={AgendaController.index.url({
                            query: { data: dia.data },
                        })}
                        preserveScroll
                        aria-current={aberto ? 'date' : undefined}
                        className={cn(
                            'bg-card hover:border-primary/40 focus-visible:ring-ring/50 flex flex-col items-center gap-0.5 rounded-lg border px-1 py-2 text-center transition-colors focus-visible:ring-2 focus-visible:outline-none',
                            aberto &&
                                'border-primary bg-primary/10 hover:border-primary',
                            !dia.atende && !aberto && 'bg-muted/40',
                        )}
                    >
                        <span
                            className={cn(
                                'text-muted-foreground text-[0.7rem] font-medium uppercase',
                                dia.data === hoje && 'text-primary',
                            )}
                        >
                            {dia.data === hoje ? 'Hoje' : nome}
                        </span>
                        <span className="text-lg leading-none font-semibold tabular-nums">
                            {numero}
                        </span>
                        <span
                            className={cn(
                                'text-muted-foreground hidden text-xs sm:block',
                                dia.marcados > 0 && 'text-foreground',
                            )}
                        >
                            {resumo(dia)}
                        </span>
                        <span
                            aria-hidden
                            className={cn(
                                'text-xs tabular-nums sm:hidden',
                                dia.marcados === 0 && 'invisible',
                            )}
                        >
                            {dia.marcados}
                        </span>
                    </Link>
                );
            })}
        </nav>
    );
}
