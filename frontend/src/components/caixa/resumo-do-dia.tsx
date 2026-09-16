import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { formatarCentavos } from '@/lib/formato';
import type { CaixaDoDiaData } from '@/types';

/** Entradas · Saídas · Saldo do dia, lado a lado no computador e empilhados no celular. */
export default function ResumoDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const saidas = caixa.saidas.length;
    const saldo = caixa.saldoDoDiaCentavos;

    return (
        <div className="grid gap-4 sm:grid-cols-3">
            <CartaoDeIndicador
                rotulo="Entradas"
                valor={formatarCentavos(caixa.totalCentavos)}
                detalhe="Pix, dinheiro e cartão"
            />
            <CartaoDeIndicador
                rotulo="Saídas"
                valor={formatarCentavos(caixa.totalSaidasCentavos)}
                detalhe={`${saidas} ${saidas === 1 ? 'saída registrada' : 'saídas registradas'}`}
            />
            <CartaoDeIndicador
                rotulo="Saldo do dia"
                valor={
                    <span
                        className={saldo < 0 ? 'text-destructive' : undefined}
                    >
                        {formatarCentavos(saldo)}
                    </span>
                }
                detalhe="Entradas menos saídas"
            />
        </div>
    );
}
