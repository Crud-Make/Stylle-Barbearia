import type { BarbeiroDoMesData } from '@/types';

/** Cartão com os cortes de cada barbeiro no mês, de quem mais cortou para quem menos. */
export default function CortesPorBarbeiro({
    barbeiros,
}: {
    barbeiros: BarbeiroDoMesData[];
}) {
    const ordenados = [...barbeiros].sort((a, b) => b.cortes - a.cortes);

    return (
        <div className="bg-card flex flex-col gap-2 rounded-xl border p-6 shadow-sm">
            <span className="text-muted-foreground text-sm font-medium">
                ✂️ Cortes por barbeiro
            </span>
            <ul className="flex flex-col gap-1">
                {ordenados.map((barbeiro) => (
                    <li
                        key={barbeiro.id}
                        className="flex items-baseline justify-between gap-3"
                    >
                        <span className="truncate">{barbeiro.nome}</span>
                        <span className="font-semibold tabular-nums">
                            {barbeiro.cortes}
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}
