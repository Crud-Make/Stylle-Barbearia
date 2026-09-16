import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
} from '@/components/cadastros/tabela';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import type { CaixaDoDiaData, FormaPagamento } from '@/types';

/** Quanto entrou hoje em cada forma de pagamento: serviços, caixinha e vendas. */
export default function EntradasDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    return (
        <div className="flex flex-col gap-3">
            <div className="flex items-baseline justify-between gap-4">
                <h3 className="font-semibold">Entradas de hoje</h3>
                <span className="text-muted-foreground text-sm">
                    {caixa.atendimentos} atendimentos
                    {caixa.atendimentosDePlano > 0 &&
                        ` · ${caixa.atendimentosDePlano} de plano`}
                </span>
            </div>
            <Tabela>
                <Cabecalho
                    colunas={[
                        'Forma',
                        'Serviços',
                        'Caixinha',
                        'Vendas',
                        'Total',
                    ]}
                />
                <tbody>
                    {caixa.entradas.map((entrada) => (
                        <Linha key={entrada.forma}>
                            <Celula>
                                {nomesDeFormaPagamento[
                                    entrada.forma as FormaPagamento
                                ] ?? entrada.forma}
                            </Celula>
                            <Celula className="tabular-nums">
                                {formatarCentavos(entrada.servicosCentavos)}
                            </Celula>
                            <Celula className="tabular-nums">
                                {formatarCentavos(entrada.caixinhaCentavos)}
                            </Celula>
                            <Celula className="tabular-nums">
                                {formatarCentavos(entrada.vendasCentavos)}
                            </Celula>
                            <Celula className="font-medium tabular-nums">
                                {formatarCentavos(entrada.totalCentavos)}
                            </Celula>
                        </Linha>
                    ))}
                    <Linha>
                        <Celula className="font-semibold">Total do dia</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula className="font-semibold tabular-nums">
                            {formatarCentavos(caixa.totalCentavos)}
                        </Celula>
                    </Linha>
                </tbody>
            </Tabela>
        </div>
    );
}
