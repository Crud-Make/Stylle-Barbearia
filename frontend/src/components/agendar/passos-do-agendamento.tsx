import EscolhaDeBarbeiro from '@/components/agendar/escolha-de-barbeiro';
import EscolhaDeDia from '@/components/agendar/escolha-de-dia';
import EscolhaDeServicos from '@/components/agendar/escolha-de-servicos';
import FormularioDoCliente from '@/components/agendar/formulario-do-cliente';
import HorariosLivres from '@/components/agendar/horarios-livres';
import Passo from '@/components/agendar/passo';
import { usePedidoDeHorario } from '@/hooks/use-pedido-de-horario';
import { totalDosServicos } from '@/lib/agendar';
import { formatarDiaCurto } from '@/lib/datas';
import { formatarCentavos, formatarDuracao } from '@/lib/formato';
import type { PaginaDeAgendarData } from '@/types';

/** Os cinco passos, cada um aparecendo quando o anterior foi escolhido. */
export default function PassosDoAgendamento({
    pagina,
    horarios,
}: {
    pagina: PaginaDeAgendarData;
    horarios: string[] | undefined;
}) {
    const { pedido, completo, carregando, ...escolher } = usePedidoDeHorario();
    const barbeiro = pagina.barbeiros.find((b) => b.id === pedido.barbeiro);
    const total = totalDosServicos(pagina.servicos, pedido.servicos);
    const totalTexto = `${formatarDuracao(total.duracaoMin)} · ${formatarCentavos(total.precoCentavos)}`;

    return (
        <>
            <Passo numero={1} titulo="Barbeiro">
                <EscolhaDeBarbeiro
                    barbeiros={pagina.barbeiros}
                    escolhido={pedido.barbeiro}
                    aoEscolher={escolher.escolherBarbeiro}
                />
            </Passo>

            {barbeiro && (
                <Passo
                    numero={2}
                    titulo="Serviços"
                    detalhe={
                        pedido.servicos.length > 0 ? totalTexto : undefined
                    }
                >
                    <EscolhaDeServicos
                        servicos={pagina.servicos}
                        escolhidos={pedido.servicos}
                        aoAlternar={escolher.alternarServico}
                    />
                </Passo>
            )}

            {barbeiro && pedido.servicos.length > 0 && (
                <Passo numero={3} titulo="Dia">
                    <EscolhaDeDia
                        dias={pagina.dias}
                        diasDaSemana={barbeiro.diasDaSemana}
                        escolhido={pedido.dia}
                        aoEscolher={escolher.escolherDia}
                    />
                </Passo>
            )}

            {completo && pedido.dia && (
                <Passo
                    numero={4}
                    titulo="Horário"
                    detalhe={formatarDiaCurto(pedido.dia)}
                >
                    <HorariosLivres
                        horarios={horarios}
                        carregando={carregando}
                        escolhido={pedido.hora}
                        aoEscolher={escolher.escolherHora}
                    />
                </Passo>
            )}

            {barbeiro && pedido.dia && pedido.hora && (
                <Passo numero={5} titulo="Seus dados">
                    <FormularioDoCliente
                        pedido={pedido}
                        resumo={`${barbeiro.nome} · ${formatarDiaCurto(pedido.dia)} às ${pedido.hora} · ${totalTexto}`}
                        botao={
                            pagina.pagarNoLink
                                ? `Pagar ${formatarCentavos(total.precoCentavos)} no Pix`
                                : 'Confirmar agendamento'
                        }
                    />
                </Passo>
            )}
        </>
    );
}
