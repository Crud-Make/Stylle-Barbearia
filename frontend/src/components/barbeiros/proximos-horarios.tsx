import { formatarDiaCurto } from '@/lib/datas';
import type { HorarioDoBarbeiroData } from '@/types';

/** Os próximos clientes marcados com o barbeiro: dia, hora, cliente e serviços. */
export default function ProximosHorarios({
    horarios,
}: {
    horarios: HorarioDoBarbeiroData[];
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">Próximos horários</h3>
            {horarios.length === 0 ? (
                <div className="text-muted-foreground rounded-xl border border-dashed p-6 text-center text-sm">
                    Nenhum horário marcado daqui para a frente.
                </div>
            ) : (
                <ul className="bg-card divide-y rounded-xl border shadow-sm">
                    {horarios.map((horario) => (
                        <li
                            key={horario.id}
                            className="flex items-center gap-4 px-4 py-3 text-sm"
                        >
                            <span className="w-24 shrink-0 tabular-nums">
                                <span className="font-medium">
                                    {formatarDiaCurto(horario.data)}
                                </span>{' '}
                                <span className="text-muted-foreground">
                                    {horario.inicio}
                                </span>
                            </span>
                            <span className="min-w-0 flex-1 truncate font-medium">
                                {horario.cliente ?? 'Sem cadastro'}
                            </span>
                            <span className="text-muted-foreground hidden truncate sm:block">
                                {horario.servicos}
                            </span>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
