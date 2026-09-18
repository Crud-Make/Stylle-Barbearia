import { paraHora } from '@/lib/agenda';
import { cn } from '@/lib/utils';

/** Coluna fixa das horas da grade: hora cheia em destaque, as outras faixas de 15 min mais apagadas. */
export default function HorasDaGrade({ linhas }: { linhas: number[] }) {
    return (
        <>
            {linhas.map((minuto, i) => (
                <div
                    key={minuto}
                    style={{ gridRow: i + 2, gridColumn: 1 }}
                    className={cn(
                        'bg-card sticky left-0 z-10 border-b pt-1 pr-2 text-right text-xs tabular-nums',
                        minuto % 60 === 0
                            ? 'border-b-border/40 text-foreground font-medium'
                            : 'text-muted-foreground/70',
                    )}
                >
                    {paraHora(minuto)}
                </div>
            ))}
        </>
    );
}
