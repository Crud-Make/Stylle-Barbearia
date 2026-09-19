import type { NumerosDaAgendaData } from '@/types';

const numeros: {
    chave: keyof NumerosDaAgendaData;
    rotulo: string;
}[] = [
    { chave: 'marcados', rotulo: '🗓️ Marcados' },
    { chave: 'atendidos', rotulo: '✅ Atendidos' },
    { chave: 'faltas', rotulo: '❌ Faltas' },
    { chave: 'desmarcados', rotulo: '🚫 Desmarcados' },
];

/** Os horários do barbeiro no mês, pela agenda: marcados e, deles, atendidos, faltas e desmarcados. */
export default function AgendaDoMes({
    agenda,
}: {
    agenda: NumerosDaAgendaData;
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">Agenda do mês</h3>
            <div className="bg-card grid grid-cols-2 divide-y rounded-xl border shadow-sm sm:grid-cols-4 sm:divide-x sm:divide-y-0">
                {numeros.map(({ chave, rotulo }) => (
                    <div key={chave} className="flex flex-col gap-1 p-4">
                        <span className="text-muted-foreground text-sm">
                            {rotulo}
                        </span>
                        <span className="text-2xl font-semibold tabular-nums">
                            {agenda[chave]}
                        </span>
                    </div>
                ))}
            </div>
        </div>
    );
}
