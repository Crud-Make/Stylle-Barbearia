import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { CaixaDoDiaData } from '@/types';

/** Entradas · Saídas · Saldo do dia, lado a lado no computador e empilhados no celular. */
export default function ResumoDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const saidas = caixa.saidas.length;
    const saldo = caixa.saldoDoDiaCentavos;

    return (
        <div className="grid gap-4 sm:grid-cols-3">
            <CartaoDeIndicador
                rotulo="💵 Entradas"
                valor={
                    <span className={corDeEntrada}>
                        {formatarCentavos(caixa.totalCentavos)}
                    </span>
                }
                detalhe="Pix, dinheiro e cartão"
            />
            <CartaoDeIndicador
                rotulo="💸 Saídas"
                valor={
                    <span
                        className={
                            caixa.totalSaidasCentavos > 0
                                ? corDeSaida
                                : undefined
                        }
                    >
                        {caixa.totalSaidasCentavos > 0 && '− '}
                        {formatarCentavos(caixa.totalSaidasCentavos)}
                    </span>
                }
                detalhe={`${saidas} ${saidas === 1 ? 'saída registrada' : 'saídas registradas'}`}
            />
            <CartaoDeIndicador
                rotulo={saldo < 0 ? '📉 Saldo do dia' : '📈 Saldo do dia'}
                valor={
                    <span className={corDoSaldo(saldo)}>
                        {formatarCentavos(saldo)}
                    </span>
                }
                detalhe="Entradas menos saídas"
            />
        </div>
    );
}
