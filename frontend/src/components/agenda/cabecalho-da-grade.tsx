import type { BarbeiroNaAgendaData } from '@/types';

/** Primeira linha da grade, fixa ao rolar: nome e jornada de cada barbeiro. */
export default function CabecalhoDaGrade({
    barbeiros,
}: {
    barbeiros: BarbeiroNaAgendaData[];
}) {
    return (
        <>
            <div
                className="bg-card sticky top-0 left-0 z-30 border-b"
                style={{ gridRow: 1, gridColumn: 1 }}
            />
            {barbeiros.map((barbeiro, i) => (
                <div
                    key={barbeiro.id}
                    style={{ gridRow: 1, gridColumn: i + 2 }}
                    className="bg-card sticky top-0 z-20 flex items-baseline justify-between gap-2 border-b border-l px-3 py-2"
                >
                    <span className="font-semibold">{barbeiro.nome}</span>
                    <span className="text-muted-foreground text-xs tabular-nums">
                        {barbeiro.inicio
                            ? `${barbeiro.inicio}–${barbeiro.fim}`
                            : '🏖️ Folga'}
                    </span>
                </div>
            ))}
        </>
    );
}
