import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { FinanceiroDoMesData } from '@/types';

/** Os números do mês: entradas, comissões, saídas e o lucro que sobra. */
export default function ResumoDoMes({
    financeiro,
}: {
    financeiro: FinanceiroDoMesData;
}) {
    return (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <CartaoDeIndicador
                rotulo="💵 Entradas"
                valor={formatarCentavos(financeiro.entradasCentavos)}
                detalhe={`${financeiro.atendimentos} atendimentos · ${formatarCentavos(financeiro.caixinhaCentavos)} de caixinha`}
            />
            <CartaoDeIndicador
                rotulo="✂️ Comissões"
                valor={formatarCentavos(financeiro.comissoesCentavos)}
                detalhe="Serviços e vendas da equipe"
            />
            <CartaoDeIndicador
                rotulo="📤 Saídas"
                valor={formatarCentavos(financeiro.saidasCentavos)}
                detalhe="Contas, produtos, vales e outros"
            />
            <CartaoDeIndicador
                rotulo="📈 Lucro"
                valor={
                    <span className={corDoSaldo(financeiro.lucroCentavos)}>
                        {formatarCentavos(financeiro.lucroCentavos)}
                    </span>
                }
                detalhe="Serviços + vendas − comissões − saídas"
            />
        </div>
    );
}
