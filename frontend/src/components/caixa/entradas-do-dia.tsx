import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
} from '@/components/cadastros/tabela';
import { corDeEntrada } from '@/lib/cores';
import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type {
    CaixaDoDiaData,
    EntradaPorFormaData,
    FormaPagamento,
} from '@/types';

/** Verde quando entrou dinheiro; apagado quando é zero. */
function cor(centavos: number): string {
    return centavos > 0 ? corDeEntrada : 'text-muted-foreground';
}

/** Uma forma de pagamento: serviços, caixinha, vendas e total. */
function LinhaDaForma({ entrada }: { entrada: EntradaPorFormaData }) {
    return (
        <Linha>
            <Celula>
                {emojiDaForma[entrada.forma as FormaPagamento]}{' '}
                {nomesDeFormaPagamento[entrada.forma as FormaPagamento] ??
                    entrada.forma}
            </Celula>
            <Celula
                className={cn('tabular-nums', cor(entrada.servicosCentavos))}
            >
                {formatarCentavos(entrada.servicosCentavos)}
            </Celula>
            <Celula
                className={cn('tabular-nums', cor(entrada.caixinhaCentavos))}
            >
                {formatarCentavos(entrada.caixinhaCentavos)}
            </Celula>
            <Celula className={cn('tabular-nums', cor(entrada.vendasCentavos))}>
                {formatarCentavos(entrada.vendasCentavos)}
            </Celula>
            <Celula
                className={cn(
                    'font-medium tabular-nums',
                    cor(entrada.totalCentavos),
                )}
            >
                {formatarCentavos(entrada.totalCentavos)}
            </Celula>
        </Linha>
    );
}

/** Quanto entrou hoje em cada forma de pagamento: serviços, caixinha e vendas. */
export default function EntradasDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    return (
        <div className="flex flex-col gap-3">
            <div className="flex items-baseline justify-between gap-4">
                <h3 className="font-semibold">💵 Entradas de hoje</h3>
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
                        <LinhaDaForma key={entrada.forma} entrada={entrada} />
                    ))}
                    <Linha>
                        <Celula className="font-semibold">Total do dia</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula
                            className={cn(
                                'font-semibold tabular-nums',
                                cor(caixa.totalCentavos),
                            )}
                        >
                            {formatarCentavos(caixa.totalCentavos)}
                        </Celula>
                    </Linha>
                </tbody>
            </Tabela>
        </div>
    );
}
