import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
} from '@/components/cadastros/tabela';
import LinhaAParte from '@/components/caixa/linha-a-parte';
import { corDeEntrada } from '@/lib/cores';
import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { EntradaPorFormaData, FormaPagamento } from '@/types';

/** Verde quando entrou dinheiro; apagado quando é zero. */
function cor(centavos: number): string {
    return centavos > 0 ? corDeEntrada : 'text-muted-foreground';
}

/** Uma forma de pagamento: serviços, caixinha, produtos, bebidas do expositor e total. */
function LinhaDaForma({ entrada }: { entrada: EntradaPorFormaData }) {
    const produtos = entrada.vendasCentavos - entrada.bebidasCentavos;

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
            <Celula className={cn('tabular-nums', cor(produtos))}>
                {formatarCentavos(produtos)}
            </Celula>
            <Celula
                className={cn('tabular-nums', cor(entrada.bebidasCentavos))}
            >
                {formatarCentavos(entrada.bebidasCentavos)}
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

/**
 * Quanto entrou em cada forma de pagamento (serviços, caixinha, produtos e bebidas), no dia do caixa ou no
 * mês do Financeiro.
 */
export default function EntradasDoDia({
    entradas,
    totalCentavos,
    titulo = '💵 Entradas do dia',
    rotuloDoTotal = 'Total do dia',
    detalhe,
    fiadoCentavos = 0,
    planoCentavos = 0,
}: {
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
    titulo?: string;
    rotuloDoTotal?: string;
    detalhe: string;
    fiadoCentavos?: number;
    planoCentavos?: number;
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
                        'Produtos',
                        'Bebidas',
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
                        <LinhaAParte
                            rotulo="💸 Inadimplente (a receber)"
                            centavos={fiadoCentavos}
                            nota="fora do total"
                            cor="text-amber-700 dark:text-amber-400"
                        />
                    )}
                    {planoCentavos > 0 && (
                        <LinhaAParte
                            rotulo="🎟️ Do plano"
                            centavos={planoCentavos}
                            nota="não entra na gaveta: já foi pago na venda do plano"
                            cor="text-emerald-700 dark:text-emerald-400"
                        />
                    )}
                </tbody>
            </Tabela>
        </div>
    );
}
