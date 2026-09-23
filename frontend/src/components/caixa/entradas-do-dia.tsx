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
import type { EntradaPorFormaData, FormaPagamento } from '@/types';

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

/**
 * Quanto entrou em cada forma de pagamento (serviços, caixinha e vendas), no dia do caixa ou no
 * mês do Financeiro.
 */
export default function EntradasDoDia({
    entradas,
    totalCentavos,
    titulo = '💵 Entradas do dia',
    rotuloDoTotal = 'Total do dia',
    detalhe,
}: {
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
    titulo?: string;
    rotuloDoTotal?: string;
    detalhe: string;
}) {
    return (
        <div className="flex flex-col gap-3">
            <div className="flex items-baseline justify-between gap-4">
                <h3 className="font-semibold">{titulo}</h3>
                <span className="text-muted-foreground text-sm">{detalhe}</span>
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
                    {entradas.map((entrada) => (
                        <LinhaDaForma key={entrada.forma} entrada={entrada} />
                    ))}
                    <Linha>
                        <Celula className="font-semibold">
                            {rotuloDoTotal}
                        </Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula
                            className={cn(
                                'font-semibold tabular-nums',
                                cor(totalCentavos),
                            )}
                        >
                            {formatarCentavos(totalCentavos)}
                        </Celula>
                    </Linha>
                </tbody>
            </Tabela>
        </div>
    );
}
