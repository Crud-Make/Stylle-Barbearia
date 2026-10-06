import { Head } from '@inertiajs/react';
import AgendaDeHoje from '@/components/meu/agenda-de-hoje';
import CabecalhoDoMeuPainel from '@/components/meu/cabecalho-do-meu-painel';
import FaixaEMeta from '@/components/meu/faixa-e-meta';
import GanhoDoMes from '@/components/meu/ganho-do-mes';
import MeusAtendimentos from '@/components/meu/meus-atendimentos';
import ProducaoDoPeriodo from '@/components/meu/producao-do-periodo';
import type { JanelaDoPainel, MeuPainelData } from '@/types';

/**
 * Meu painel (app do barbeiro): os cortes do período, o ganho do mês, a faixa de comissão, a meta,
 * a agenda de hoje e os atendimentos, só do próprio barbeiro.
 */
export default function MeuPainel({
    janela,
    data,
    hoje,
    painel,
}: {
    janela: JanelaDoPainel;
    data: string;
    hoje: string;
    painel: MeuPainelData;
}) {
    return (
        <>
            <Head title="Meu painel" />

            <div className="mx-auto flex w-full max-w-4xl flex-col gap-5 p-4 md:p-6">
                <CabecalhoDoMeuPainel
                    barbeiro={painel.barbeiro}
                    janela={janela}
                    data={data}
                />
                <ProducaoDoPeriodo
                    producao={painel.producao}
                    anterior={painel.anterior}
                    janela={janela}
                    hoje={hoje}
                />
                <GanhoDoMes ganho={painel.ganho} />
                <FaixaEMeta faixa={painel.faixa} meta={painel.meta} />
                <AgendaDeHoje horarios={painel.agendaDeHoje} />
                <MeusAtendimentos atendimentos={painel.atendimentos} />
            </div>
        </>
    );
}
