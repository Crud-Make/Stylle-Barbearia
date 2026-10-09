import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import BotoesDeMarcar from '@/components/agenda/botoes-de-marcar';
import type { Vaga } from '@/components/agenda/dialogo-de-marcacao';
import Heading from '@/components/heading';
import SeletorDeDia from '@/components/seletor-de-dia';
import { formatarDataPorExtenso } from '@/lib/formato';
import type { AgendaDoDiaData } from '@/types';

/** Título com o dia e quantos clientes, a troca de dia e, para quem marca, os botões de marcar. */
export default function CabecalhoDaAgenda({
    agenda,
    daQuemMarca,
    podeMarcar,
    aoAbrir,
}: {
    agenda: AgendaDoDiaData;
    /** A agenda que o formulário de marcar usa (para o barbeiro, só a coluna dele). */
    daQuemMarca: AgendaDoDiaData;
    podeMarcar: boolean;
    aoAbrir: (vaga: Vaga) => void;
}) {
    const marcados = agenda.horarios.filter(
        (h) => h.status !== 'faltou',
    ).length;

    return (
        <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
            <Heading
                title="🗓️ Agenda"
                description={`${formatarDataPorExtenso(agenda.data)} · ${marcados} ${marcados === 1 ? 'cliente' : 'clientes'}`}
            />
            <div className="flex items-center gap-2">
                <SeletorDeDia
                    data={agenda.data}
                    url={(iso) =>
                        AgendaController.index.url({ query: { data: iso } })
                    }
                />
                {podeMarcar && (
                    <BotoesDeMarcar agenda={daQuemMarca} aoAbrir={aoAbrir} />
                )}
            </div>
        </div>
    );
}
