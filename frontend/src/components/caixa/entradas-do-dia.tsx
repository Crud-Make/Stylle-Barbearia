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
                {entrada.fiadosRecebidosCentavos > 0 && (
                    <span className="text-muted-foreground block text-xs font-normal">
                        inclui{' '}
                        {formatarCentavos(entrada.fiadosRecebidosCentavos)}{' '}
                        recebido de inadimplentes
                    </span>
                )}
            </Celula>
        </Linha>
    );
}

/** Serviço lançado no fiado: faturou, mas o dinheiro não está no caixa (fica fora do total). */
function LinhaDoFiado({ centavos }: { centavos: number }) {
    return (
        <Linha>
            <Celula className="text-amber-700 dark:text-amber-400">
                💸 Inadimplente (a receber)
            </Celula>
            <Celula className="text-amber-700 tabular-nums dark:text-amber-400">
                {formatarCentavos(centavos)}
            </Celula>
            <Celula>{null}</Celula>
            <Celula>{null}</Celula>
            <Celula className="text-muted-foreground text-xs">
                fora do total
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
    fiadoCentavos = 0,
}: {
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
    titulo?: string;
    rotuloDoTotal?: string;
    detalhe: string;
    fiadoCentavos?: number;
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
                    {fiadoCentavos > 0 && (
                        <LinhaDoFiado centavos={fiadoCentavos} />
                    )}
                </tbody>
            </Tabela>
        </div>
    );
}
