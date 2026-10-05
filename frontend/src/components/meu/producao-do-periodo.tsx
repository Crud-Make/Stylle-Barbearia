import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import MiniBarras from '@/components/painel/graficos/mini-barras';
import { formatarCentavos } from '@/lib/formato';
import { comparacao, diasDoPeriodo } from '@/lib/meu-painel';
import type { JanelaDoPainel, ProducaoDoPeriodoData } from '@/types';

const rotuloDaJanela: Record<JanelaDoPainel, string> = {
    dia: 'no dia',
    semana: 'na semana',
    mes: 'no mês',
};

/** Atendimentos, serviços, faturado e caixinha do período, com a comparação e as barras por dia. */
export default function ProducaoDoPeriodo({
    producao,
    anterior,
    janela,
    hoje,
}: {
    producao: ProducaoDoPeriodoData;
    anterior: ProducaoDoPeriodoData;
    janela: JanelaDoPainel;
    hoje: string;
}) {
    const periodo = rotuloDaJanela[janela];
    const dias = diasDoPeriodo(
        producao.inicio,
        producao.fim,
        producao.porDia,
        hoje,
    );

    return (
        <section className="flex flex-col gap-3" aria-label="Meus cortes">
            <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <CartaoDeIndicador
                    rotulo={`✂️ Atendimentos ${periodo}`}
                    valor={producao.atendimentos}
                    detalhe={
                        comparacao(
                            producao.atendimentos,
                            anterior.atendimentos,
                            janela,
                        ) ?? 'Fechados no caixa'
                    }
                    destaque
                />
                <CartaoDeIndicador
                    rotulo="💈 Serviços"
                    valor={producao.servicos}
                    detalhe="Corte + barba contam 2"
                />
                <CartaoDeIndicador
                    rotulo="💰 Faturado"
                    valor={formatarCentavos(producao.faturadoCentavos)}
                    detalhe="Serviços, sem a caixinha"
                />
                <CartaoDeIndicador
                    rotulo="🤝 Caixinha"
                    valor={formatarCentavos(producao.caixinhaCentavos)}
                />
            </div>
            {janela !== 'dia' && dias.some((dia) => dia.valor > 0) && (
                <div className="bg-card rounded-xl border p-4 shadow-sm">
                    <MiniBarras
                        altura={80}
                        rodape="Atendimentos por dia"
                        pontos={dias.map((dia) => ({
                            ...dia,
                            balao: `${dia.valor} ${dia.valor === 1 ? 'atendimento' : 'atendimentos'}`,
                        }))}
                    />
                </div>
            )}
        </section>
    );
}
