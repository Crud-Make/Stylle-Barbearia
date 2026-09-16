import { Head, usePoll } from '@inertiajs/react';
import { useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import DialogoDeMarcacao from '@/components/agenda/dialogo-de-marcacao';
import type { Vaga } from '@/components/agenda/dialogo-de-marcacao';
import DialogoDoHorario from '@/components/agenda/dialogo-do-horario';
import GradeDaAgenda from '@/components/agenda/grade-da-agenda';
import NavegacaoDoDia from '@/components/agenda/navegacao-do-dia';
import Heading from '@/components/heading';
import { formatarDataPorExtenso } from '@/lib/formato';
import type {
    AgendaDoDiaData,
    ClienteParaMarcarData,
    HorarioMarcadoData,
} from '@/types';

/** Agenda do dia por barbeiro: clique numa vaga para marcar, num horário para ver ou dar falta. */
export default function Agenda({
    agenda,
    podeMarcar,
    clientes,
}: {
    agenda: AgendaDoDiaData;
    podeMarcar: boolean;
    clientes?: ClienteParaMarcarData[];
}) {
    const [vaga, setVaga] = useState<Vaga | null>(null);
    const [aberto, setAberto] = useState<HorarioMarcadoData | null>(null);
    const marcados = agenda.horarios.filter(
        (h) => h.status !== 'faltou',
    ).length;

    usePoll(60_000, { only: ['agenda'] });

    return (
        <>
            <Head title="Agenda" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
                    <Heading
                        title="Agenda"
                        description={`${formatarDataPorExtenso(agenda.data)} · ${marcados} ${marcados === 1 ? 'horário marcado' : 'horários marcados'}`}
                    />
                    <NavegacaoDoDia data={agenda.data} />
                </div>

                {podeMarcar && (
                    <p className="text-muted-foreground -mt-3 text-sm">
                        Clique numa vaga livre para marcar. Áreas listradas
                        estão fora da jornada.
                    </p>
                )}

                <GradeDaAgenda
                    agenda={agenda}
                    podeMarcar={podeMarcar}
                    aoEscolherVaga={(barbeiro, hora) =>
                        setVaga({ barbeiro, hora })
                    }
                    aoAbrirHorario={setAberto}
                />
            </div>

            <DialogoDeMarcacao
                vaga={vaga}
                data={agenda.data}
                servicos={agenda.servicos}
                clientes={clientes}
                aoFechar={() => setVaga(null)}
            />
            <DialogoDoHorario
                horario={aberto}
                barbeiro={
                    agenda.barbeiros.find(
                        (b) => b.id === aberto?.profissionalId,
                    )?.nome ?? ''
                }
                podeMarcar={podeMarcar}
                aoFechar={() => setAberto(null)}
            />
        </>
    );
}

Agenda.layout = {
    breadcrumbs: [{ title: 'Agenda', href: AgendaController.index() }],
};
