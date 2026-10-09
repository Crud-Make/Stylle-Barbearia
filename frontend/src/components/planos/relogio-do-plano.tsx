import { contagemDoPlano } from '@/lib/planos';
import { cn } from '@/lib/utils';

const cores = {
    ok: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
    perto: 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
    acabando: 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300',
};

/** O reloginho do plano: quantos dias faltam para vencer. */
export default function RelogioDoPlano({
    diasRestantes,
}: {
    diasRestantes: number | null;
}) {
    const { texto, tom } = contagemDoPlano(diasRestantes);

    return (
        <span
            className={cn(
                'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold tabular-nums',
                cores[tom],
            )}
        >
            ⏳ {texto}
        </span>
    );
}
