import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { formatarCentavos } from '@/lib/formato';
import type { BarbeariaNaTela } from '@/types';

/** A fileira de números do dia. Quem não vê valores recebe só as contagens. */
export default function IndicadoresDoDia({
    barbearia,
}: {
    barbearia: BarbeariaNaTela;
}) {
    const mostrarValores = barbearia.faturamentoCentavos !== undefined;

    return (
        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <CartaoDeIndicador
                rotulo="Cortes no dia"
                valor={barbearia.atendimentos}
                destaque
                detalhe="atendimentos fechados"
            />
            {mostrarValores ? (
                <>
                    <CartaoDeIndicador
                        rotulo="Faturamento de serviços"
                        valor={formatarCentavos(
                            barbearia.faturamentoCentavos ?? 0,
                        )}
                    />
                    <CartaoDeIndicador
                        rotulo="Produtos vendidos"
                        valor={barbearia.vendasQuantidade}
                        detalhe={`${formatarCentavos(barbearia.vendasCentavos ?? 0)} em vendas`}
                    />
                    <CartaoDeIndicador
                        rotulo="Caixinha"
                        valor={formatarCentavos(
                            barbearia.caixinhaCentavos ?? 0,
                        )}
                        detalhe="vai para os barbeiros"
                    />
                </>
            ) : (
                <CartaoDeIndicador
                    rotulo="Produtos vendidos"
                    valor={barbearia.vendasQuantidade}
                    detalhe="no dia"
                />
            )}
        </div>
    );
}
