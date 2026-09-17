import { Head, usePoll } from '@inertiajs/react';
import { useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import BotoesDeMarcar from '@/components/agenda/botoes-de-marcar';
import DialogoDeMarcacao from '@/components/agenda/dialogo-de-marcacao';
import type { Vaga } from '@/components/agenda/dialogo-de-marcacao';
import GradeDaAgenda from '@/components/agenda/grade-da-agenda';
import SemanaDaAgenda from '@/components/agenda/semana-da-agenda';
import Heading from '@/components/heading';
import SeletorDeDia from '@/components/seletor-de-dia';
import { formatarDataPorExtenso } from '@/lib/formato';
import type {
    AgendaDoDiaData,
    ClienteParaMarcarData,
    DiaDaSemanaData,
} from '@/types';

/** Agenda do dia por barbeiro: marcar numa vaga, pelo botão ou no encaixe; arrastar remarca; falta e desmarcar no "⋯". */
export default function Agenda({
    agenda,
    semana,
    podeMarcar,
    clientes,
}: {
    agenda: AgendaDoDiaData;
    semana: DiaDaSemanaData[];
    podeMarcar: boolean;
    clientes?: ClienteParaMarcarData[];
}) {
    const [vaga, setVaga] = useState<Vaga | null>(null);
    const marcados = agenda.horarios.filter(
        (h) => h.status !== 'faltou',
    ).length;

    usePoll(60_000, { only: ['agenda', 'semana'] });

    return (
        <>
            <Head title="🗓️ Agenda" />

            <div className="flex flex-col gap-4 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
                    <Heading
                        title="🗓️ Agenda"
                        description={`${formatarDataPorExtenso(agenda.data)} · ${marcados} ${marcados === 1 ? 'cliente' : 'clientes'}`}
                    />
                    <div className="flex items-center gap-2">
                        <SeletorDeDia
                            data={agenda.data}
                            url={(iso) =>
                                AgendaController.index.url({
                                    query: { data: iso },
                                })
                            }
                        />
                        {podeMarcar && (
                            <BotoesDeMarcar agenda={agenda} aoAbrir={setVaga} />
                        )}
                    </div>
                </div>

                <SemanaDaAgenda semana={semana} data={agenda.data} />

                <GradeDaAgenda
                    agenda={agenda}
                    podeMarcar={podeMarcar}
                    aoMarcar={(barbeiro, hora) =>
                        setVaga({ barbeiroId: barbeiro.id, hora })
                    }
                />
            </div>

            <DialogoDeMarcacao
                vaga={vaga}
                agenda={agenda}
                clientes={clientes}
                aoFechar={() => setVaga(null)}
            />
        </>
    );
}

Agenda.layout = {
    breadcrumbs: [{ title: 'Agenda', href: AgendaController.index() }],
};
