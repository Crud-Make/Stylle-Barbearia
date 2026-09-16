import { corDeEntrada, corDeSaida } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { CaixaDoDiaData, SituacaoDoCaixaData } from '@/types';

function LinhaDeValor({
    rotulo,
    centavos,
    forte = false,
    cor,
}: {
    rotulo: string;
    centavos: number;
    forte?: boolean;
    cor?: string;
}) {
    return (
        <div
            className={cn(
                'flex justify-between gap-4 text-sm',
                forte && 'border-t pt-2 font-semibold',
            )}
        >
            <span className={forte ? undefined : 'text-muted-foreground'}>
                {rotulo}
            </span>
            <span className={cn('tabular-nums', cor)}>
                {formatarCentavos(centavos)}
            </span>
        </div>
    );
}

/** Conta do dinheiro da gaveta: fundo de troco + recebido − saídas em dinheiro; no fechamento, a diferença. */
export default function ConferenciaDoDinheiro({
    caixa,
    situacao,
}: {
    caixa: CaixaDoDiaData;
    situacao: SituacaoDoCaixaData;
}) {
    const saidas = caixa.saidasEmDinheiroCentavos;
    const recebido =
        caixa.dinheiroEsperadoCentavos -
        situacao.valorAberturaCentavos +
        saidas;
    const diferenca = caixa.diferencaCentavos;

    return (
        <div className="bg-card flex flex-col gap-2 rounded-xl border p-6 shadow-sm">
            <h3 className="mb-2 font-semibold">🪙 Dinheiro na gaveta</h3>
            <LinhaDeValor
                rotulo="Fundo de troco"
                centavos={situacao.valorAberturaCentavos}
            />
            <LinhaDeValor
                rotulo="Recebido em dinheiro"
                centavos={recebido}
                cor={recebido > 0 ? corDeEntrada : undefined}
            />
            <LinhaDeValor
                rotulo="Saídas em dinheiro"
                centavos={saidas === 0 ? 0 : -saidas}
                cor={saidas > 0 ? corDeSaida : undefined}
            />
            <LinhaDeValor
                rotulo="Deveria ter"
                centavos={caixa.dinheiroEsperadoCentavos}
                cor={
                    caixa.dinheiroEsperadoCentavos < 0 ? corDeSaida : undefined
                }
                forte
            />
            {situacao.valorContadoCentavos !== null && diferenca !== null && (
                <>
                    <LinhaDeValor
                        rotulo="Contado no fechamento"
                        centavos={situacao.valorContadoCentavos}
                    />
                    <div
                        className={cn(
                            'flex justify-between gap-4 border-t pt-2 text-sm font-semibold',
                            diferenca < 0 ? corDeSaida : corDeEntrada,
                        )}
                    >
                        <span>
                            {diferenca === 0
                                ? '✅ Caixa confere'
                                : diferenca < 0
                                  ? '⚠️ Faltou'
                                  : '🤑 Sobrou'}
                        </span>
                        <span className="tabular-nums">
                            {formatarCentavos(Math.abs(diferenca))}
                        </span>
                    </div>
                </>
            )}
        </div>
    );
}
