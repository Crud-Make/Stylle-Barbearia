import { Head } from '@inertiajs/react';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import AgendaDoMes from '@/components/barbeiros/agenda-do-mes';
import ClientesDoBarbeiro from '@/components/barbeiros/clientes-do-barbeiro';
import CortesDoMes from '@/components/barbeiros/cortes-do-mes';
import ProximosHorarios from '@/components/barbeiros/proximos-horarios';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import SeletorDeMes from '@/components/seletor-de-mes';
import { emojiDoPapel } from '@/lib/emojis';
import { formatarCentavos, nomesDePapel } from '@/lib/formato';
import type {
    CorteFeitoData,
    CortesDoBarbeiroData,
    HorarioDoBarbeiroData,
    NumerosDaAgendaData,
    ProfissionalData,
} from '@/types';

/**
 * Tela de um barbeiro: cortes do mês, faturado (para quem pode ver), agenda do mês, próximos
 * horários, cada cabelo cortado e os clientes atendidos.
 */
export default function Profissional({
    profissional,
    cortes,
    agenda,
    proximos,
    cortesFeitos,
}: {
    profissional: ProfissionalData;
    cortes: CortesDoBarbeiroData;
    agenda: NumerosDaAgendaData;
    proximos: HorarioDoBarbeiroData[];
    cortesFeitos: CorteFeitoData[];
}) {
    return (
        <>
            <Head title={profissional.nome} />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div className="flex items-center gap-3">
                        <FotoDoProfissional
                            nome={profissional.nome}
                            fotoUrl={profissional.foto_url}
                            className="size-12"
                            classeDasIniciais="text-base font-semibold"
                        />
                        <div className="flex flex-col gap-0.5">
                            <h2 className="text-xl font-semibold tracking-tight">
                                {profissional.nome}
                            </h2>
                            <span className="text-muted-foreground text-sm">
                                {emojiDoPapel[profissional.papel]}{' '}
                                {nomesDePapel[profissional.papel]}
                            </span>
                        </div>
                    </div>
                    <SeletorDeMes
                        mes={cortes.mes}
                        url={(mes) =>
                            BarbeiroController.show.url(profissional.id, {
                                query: { mes },
                            })
                        }
                    />
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <CartaoDeIndicador
                        rotulo="✂️ Cortes no mês"
                        valor={cortes.cortes}
                        detalhe="Fechados no caixa"
                        destaque
                    />
                    {cortes.faturadoCentavos !== null && (
                        <CartaoDeIndicador
                            rotulo="💰 Faturado no mês"
                            valor={formatarCentavos(cortes.faturadoCentavos)}
                            detalhe="Serviços, sem a caixinha"
                        />
                    )}
                    <CartaoDeIndicador
                        rotulo="👥 Clientes diferentes"
                        valor={cortes.clientes.length}
                        detalhe="Com cadastro"
                    />
                    <CartaoDeIndicador
                        rotulo="🙋 Sem cadastro"
                        valor={cortes.semCadastro}
                        detalhe="Cortes sem cliente escolhido"
                    />
                </div>

                <AgendaDoMes agenda={agenda} />
                <ProximosHorarios horarios={proximos} />
                <CortesDoMes cortes={cortesFeitos} />

                <div className="flex flex-col gap-3">
                    <h3 className="font-semibold">Clientes atendidos</h3>
                    <ClientesDoBarbeiro clientes={cortes.clientes} />
                </div>
            </div>
        </>
    );
}

Profissional.layout = {
    breadcrumbs: [{ title: 'Barbeiros', href: BarbeiroController.index() }],
};
