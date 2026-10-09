import { Head, usePoll } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import { AcoesDaAgendaContext } from '@/components/agenda/acoes-da-agenda';
import CabecalhoDaAgenda from '@/components/agenda/cabecalho-da-agenda';
import DialogoDeMarcacao from '@/components/agenda/dialogo-de-marcacao';
import type { Vaga } from '@/components/agenda/dialogo-de-marcacao';
import DialogoDeEditarCliente from '@/components/agenda/dialogo-de-editar-cliente';
import DialogoDeTrocarCliente from '@/components/agenda/dialogo-de-trocar-cliente';
import EscolhaDoBarbeiro from '@/components/agenda/escolha-do-barbeiro';
import GradeDaAgenda from '@/components/agenda/grade-da-agenda';
import SemanaDaAgenda from '@/components/agenda/semana-da-agenda';
import { useAgendaNaTela } from '@/hooks/use-agenda-na-tela';
import type {
    AgendaDoDiaData,
    ClienteParaMarcarData,
    DiaDaSemanaData,
    HorarioMarcadoData,
} from '@/types';

/**
 * Agenda do dia por barbeiro: marcar numa vaga, pelo botão ou no encaixe; arrastar remarca; trocar e
 * editar o cliente, falta e desmarcar no "⋯". O barbeiro faz isso só na própria coluna; no celular, um
 * barbeiro por vez.
 */
export default function Agenda({
    agenda,
    semana,
    podeMarcar,
    soNaColuna,
    clientes,
}: {
    agenda: AgendaDoDiaData;
    semana: DiaDaSemanaData[];
    podeMarcar: boolean;
    soNaColuna: string | null;
    clientes?: ClienteParaMarcarData[];
}) {
    const tela = useAgendaNaTela(agenda, podeMarcar, soNaColuna);
    const [vaga, setVaga] = useState<Vaga | null>(null);
    const [trocando, setTrocando] = useState<HorarioMarcadoData | null>(null);
    const [editando, setEditando] = useState<string | null>(null);
    const acoes = useMemo(
        () => ({
            trocarCliente: setTrocando,
            editarCliente: soNaColuna === null ? setEditando : null,
        }),
        [soNaColuna],
    );

    usePoll(60_000, { only: ['agenda', 'semana'] });

    return (
        <AcoesDaAgendaContext value={acoes}>
            <Head title="🗓️ Agenda" />

            <div className="flex flex-col gap-4 p-4">
                <CabecalhoDaAgenda
                    agenda={agenda}
                    daQuemMarca={tela.daQuemMarca}
                    podeMarcar={podeMarcar}
                    aoAbrir={setVaga}
                />

                <SemanaDaAgenda semana={semana} data={agenda.data} />

                {tela.celular && (
                    <EscolhaDoBarbeiro
                        barbeiros={agenda.barbeiros}
                        escolhido={tela.escolhido}
                        aoEscolher={tela.escolher}
                    />
                )}

                <GradeDaAgenda
                    agenda={agenda}
                    soOBarbeiro={tela.soOBarbeiro}
                    podeMarcarNa={tela.podeMarcarNa}
                    aoMarcar={(barbeiro, hora) =>
                        setVaga({ barbeiroId: barbeiro.id, hora })
                    }
                />
            </div>

            <DialogoDeMarcacao
                vaga={vaga}
                agenda={tela.daQuemMarca}
                clientes={clientes}
                aoFechar={() => setVaga(null)}
            />
            <DialogoDeTrocarCliente
                horario={trocando}
                clientes={clientes}
                aoFechar={() => setTrocando(null)}
            />
            <DialogoDeEditarCliente
                clienteId={editando}
                clientes={clientes}
                aoFechar={() => setEditando(null)}
            />
        </AcoesDaAgendaContext>
    );
}

Agenda.layout = {
    breadcrumbs: [{ title: 'Agenda', href: AgendaController.index() }],
};
