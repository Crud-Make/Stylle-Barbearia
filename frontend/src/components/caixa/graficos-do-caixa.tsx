import EntrouESaiuDoDia from '@/components/caixa/graficos/entrou-e-saiu-do-dia';
import MovimentoPorHora from '@/components/caixa/graficos/movimento-por-hora';
import PorBarbeiroNoDia from '@/components/caixa/graficos/por-barbeiro-no-dia';
import FormasDoMes from '@/components/financeiro/formas-do-mes';
import type { CaixaDoDiaData, GraficosDoCaixaData } from '@/types';

/** Os gráficos do caixa do dia: entrou × saiu, como pagaram, por barbeiro e movimento por hora. */
export default function GraficosDoCaixa({
    caixa,
    graficos,
}: {
    caixa: CaixaDoDiaData;
    graficos: GraficosDoCaixaData;
}) {
    return (
        <div className="grid gap-4 md:grid-cols-2">
            <EntrouESaiuDoDia caixa={caixa} />
            <FormasDoMes
                titulo="Como pagaram hoje"
                vazio="Nada entrou ainda."
                entradas={caixa.entradas}
                totalCentavos={caixa.totalCentavos}
            />
            <PorBarbeiroNoDia barbeiros={graficos.porBarbeiro} />
            <MovimentoPorHora horas={graficos.porHora} />
        </div>
    );
}
