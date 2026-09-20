import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import MiniBarras from '@/components/painel/graficos/mini-barras';
import { corDeEntrada } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { BarbeariaNaTela } from '@/types';
import type { DiaNaTela } from '@/types/painel';

/** A fileira de números do dia, cada um dos dois principais com os 14 dias atrás dele. */
export default function IndicadoresDoDia({
    barbearia,
    porDia,
}: {
    barbearia: BarbeariaNaTela;
    porDia: DiaNaTela[];
}) {
    const mostrarValores = barbearia.faturamentoCentavos !== undefined;
    const cortes = porDia.map((dia) => ({
        data: dia.data,
        valor: dia.atendimentos,
        balao: `${dia.atendimentos} cortes`,
    }));
    const faturamento = porDia.map((dia) => ({
        data: dia.data,
        valor: dia.faturamentoCentavos ?? 0,
        balao: formatarCentavos(dia.faturamentoCentavos ?? 0),
    }));

    return (
        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <CartaoDeIndicador
                rotulo="✂️ Cortes no dia"
                valor={barbearia.atendimentos}
                destaque
                detalhe="atendimentos fechados"
                grafico={
                    <MiniBarras
                        pontos={cortes}
                        rodape="últimos 14 dias · verde bateu a meta do dia"
                        metaPorDia={barbearia.progresso?.metaPorDia ?? null}
                    />
                }
            />
            {mostrarValores ? (
                <>
                    <CartaoDeIndicador
                        rotulo="💰 Faturamento de serviços"
                        valor={
                            <span className={corDeEntrada}>
                                {formatarCentavos(
                                    barbearia.faturamentoCentavos ?? 0,
                                )}
                            </span>
                        }
                        grafico={
                            <MiniBarras
                                pontos={faturamento}
                                rodape="últimos 14 dias"
                            />
                        }
                    />
                    <CartaoDeIndicador
                        rotulo="🧴 Produtos vendidos"
                        valor={barbearia.vendasQuantidade}
                        detalhe={`${formatarCentavos(barbearia.vendasCentavos ?? 0)} em vendas`}
                    />
                    <CartaoDeIndicador
                        rotulo="🙏 Caixinha"
                        valor={
                            <span className={corDeEntrada}>
                                {formatarCentavos(
                                    barbearia.caixinhaCentavos ?? 0,
                                )}
                            </span>
                        }
                        detalhe="vai para os barbeiros"
                    />
                </>
            ) : (
                <CartaoDeIndicador
                    rotulo="🧴 Produtos vendidos"
                    valor={barbearia.vendasQuantidade}
                    detalhe="no dia"
                />
            )}
        </div>
    );
}
