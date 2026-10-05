import type { HorarioDeHojeData, StatusAgendamento } from '@/types';

const situacao: Partial<Record<StatusAgendamento, string>> = {
    atendido: '✅ Atendido',
    faltou: '❌ Faltou',
};

/** O que vai ser feito: o corte do cardápio e os serviços. */
function oQueFazer(horario: HorarioDeHojeData): string {
    return [horario.corte, ...horario.servicos]
        .filter((parte) => parte !== null && parte !== '')
        .join(' + ');
}

/** Os horários de hoje do barbeiro, em ordem de hora. */
export default function AgendaDeHoje({
    horarios,
}: {
    horarios: HorarioDeHojeData[];
}) {
    return (
        <section className="bg-card flex flex-col rounded-xl border p-6 shadow-sm">
            <h2 className="font-semibold">📅 Minha agenda de hoje</h2>
            {horarios.length === 0 ? (
                <p className="text-muted-foreground mt-2 text-sm">
                    Nenhum horário marcado para hoje.
                </p>
            ) : (
                <ul className="divide-y">
                    {horarios.map((horario) => (
                        <li
                            key={horario.id}
                            className="flex items-start justify-between gap-3 py-3"
                        >
                            <div className="flex min-w-0 flex-col gap-0.5">
                                <span className="truncate font-medium">
                                    {horario.cliente ?? 'Sem cliente'}
                                </span>
                                <span className="text-muted-foreground text-sm">
                                    {oQueFazer(horario) || 'Serviço a combinar'}
                                </span>
                            </div>
                            <div className="flex shrink-0 flex-col items-end gap-0.5">
                                <span className="font-semibold tabular-nums">
                                    {horario.inicio}
                                </span>
                                <span className="text-muted-foreground text-xs">
                                    {situacao[horario.status] ??
                                        `até ${horario.fim}`}
                                </span>
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
}
