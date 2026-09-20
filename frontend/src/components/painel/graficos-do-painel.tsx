import CortesPorBarbeiro from '@/components/painel/graficos/cortes-por-barbeiro';
import CortesPorDia from '@/components/painel/graficos/cortes-por-dia';
import FormasDePagamento from '@/components/painel/graficos/formas-de-pagamento';
import HorariosMaisCheios from '@/components/painel/graficos/horarios-mais-cheios';
import type { CartaoNaTela, GraficosNaTela } from '@/types/painel';

/**
 * Os gráficos do painel. Cada um responde uma pergunta só: o movimento está subindo, como o
 * dinheiro entrou hoje, quem está perto da meta e quando a barbearia enche.
 */
export default function GraficosDoPainel({
    graficos,
    barbeiros,
    metaPorDia = null,
}: {
    graficos: GraficosNaTela;
    barbeiros: CartaoNaTela[];
    metaPorDia?: number | null;
}) {
    return (
        <div className="flex flex-col gap-4">
            <div className="grid gap-4 lg:grid-cols-3">
                <div className="lg:col-span-2">
                    <CortesPorDia
                        dias={graficos.porDia}
                        metaPorDia={metaPorDia}
                    />
                </div>
                <FormasDePagamento formas={graficos.formasDePagamento} />
            </div>
            <div className="grid gap-4 lg:grid-cols-2">
                <CortesPorBarbeiro barbeiros={barbeiros} />
                <HorariosMaisCheios horarios={graficos.horarios} />
            </div>
        </div>
    );
}
