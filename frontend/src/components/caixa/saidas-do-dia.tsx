import CartoesDeSaidas from '@/components/caixa/cartoes-de-saidas';
import TabelaDeSaidas from '@/components/caixa/tabela-de-saidas';
import { corDeSaida } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { CaixaDoDiaData } from '@/types';

/** Dinheiro que saiu hoje: tabela no computador, cartões no celular. */
export default function SaidasDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const quantidade = caixa.saidas.length;

    return (
        <div className="flex flex-col gap-3">
            <div className="flex items-baseline justify-between gap-4">
                <h3 className="font-semibold">💸 Saídas de hoje</h3>
                <span className="text-muted-foreground text-sm">
                    {quantidade} {quantidade === 1 ? 'saída' : 'saídas'} ·{' '}
                    <span
                        className={
                            quantidade > 0
                                ? `tabular-nums ${corDeSaida}`
                                : 'tabular-nums'
                        }
                    >
                        {formatarCentavos(caixa.totalSaidasCentavos)}
                    </span>
                </span>
            </div>
            <div className="hidden md:block">
                <TabelaDeSaidas
                    saidas={caixa.saidas}
                    totalCentavos={caixa.totalSaidasCentavos}
                />
            </div>
            <div className="md:hidden">
                <CartoesDeSaidas saidas={caixa.saidas} />
            </div>
        </div>
    );
}
