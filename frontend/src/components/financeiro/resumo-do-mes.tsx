import VariacaoDoMes from '@/components/financeiro/variacao-do-mes';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { FinanceiroDoMesData } from '@/types';

/** O plano no lucro: conta a parte de cada corte feito; a venda é só dinheiro que entrou. */
function PlanoNoLucro({ financeiro }: { financeiro: FinanceiroDoMesData }) {
    if (
        financeiro.planoCentavos === 0 &&
        financeiro.vendaDePlanosCentavos === 0
    ) {
        return null;
    }

    return (
        <span className="block">
            🎟️ {formatarCentavos(financeiro.planoCentavos)} de cortes do plano
            (a venda de {formatarCentavos(financeiro.vendaDePlanosCentavos)} só
            entrou no caixa)
        </span>
    );
}

/**
 * Os números do mês: entradas em verde, comissões e saídas em vermelho e o lucro na cor do saldo,
 * com a comparação com o mês anterior no mesmo trecho.
 */
export default function ResumoDoMes({
    financeiro,
}: {
    financeiro: FinanceiroDoMesData;
}) {
    const anterior = financeiro.mesAnterior;

    return (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <CartaoDeIndicador
                rotulo="💵 Entrou"
                valor={
                    <span className={corDeEntrada}>
                        {formatarCentavos(financeiro.entradasCentavos)}
                    </span>
                }
                detalhe={
                    anterior ? (
                        <VariacaoDoMes
                            atual={financeiro.entradasCentavos}
                            anterior={anterior.entradasCentavos}
                            comparacao={anterior}
                        />
                    ) : undefined
                }
            />
            <CartaoDeIndicador
                rotulo="✂️ Comissões"
                valor={
                    <span className={corDeSaida}>
                        {formatarCentavos(financeiro.comissoesCentavos)}
                    </span>
                }
                detalhe={
                    financeiro.salariosCentavos > 0
                        ? `Serviços e vendas, mais ${formatarCentavos(financeiro.salariosCentavos)} de salários fixos (já tirados do lucro)`
                        : 'Serviços e vendas da equipe'
                }
            />
            <CartaoDeIndicador
                rotulo="📤 Saídas do caixa"
                valor={
                    <span className={corDeSaida}>
                        {formatarCentavos(financeiro.saidasCentavos)}
                    </span>
                }
                detalhe="Contas, produtos, vales e outros"
            />
            <CartaoDeIndicador
                rotulo="📈 Lucro"
                valor={
                    <span className={corDoSaldo(financeiro.lucroCentavos)}>
                        {formatarCentavos(financeiro.lucroCentavos)}
                    </span>
                }
                detalhe={
                    <>
                        {anterior && (
                            <VariacaoDoMes
                                atual={financeiro.lucroCentavos}
                                anterior={anterior.lucroCentavos}
                                comparacao={anterior}
                            />
                        )}
                        <PlanoNoLucro financeiro={financeiro} />
                    </>
                }
            />
        </div>
    );
}
