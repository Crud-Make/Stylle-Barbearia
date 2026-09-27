import AcertoEmBarras from '@/components/financeiro/acerto-em-barras';
import { CartaoDeGrafico } from '@/components/financeiro/pecas-do-grafico';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { AcertoDoBarbeiroData } from '@/types';

/** Uma linha da conta: o nome da parcela à esquerda e o valor com sinal à direita. */
function Parcela({
    rotulo,
    centavos,
    sinal,
}: {
    rotulo: string;
    centavos: number;
    sinal: '+' | '−';
}) {
    return (
        <div className="flex justify-between gap-2 text-sm">
            <dt className="text-muted-foreground">{rotulo}</dt>
            <dd
                className={cn(
                    'tabular-nums',
                    centavos > 0 && (sinal === '+' ? corDeEntrada : corDeSaida),
                )}
            >
                {sinal} {formatarCentavos(centavos)}
            </dd>
        </div>
    );
}

/**
 * A conta final de cada barbeiro no mês, como nas abas de barbeiro da planilha: comissão dos
 * cortes + comissão dos produtos + caixinha − vales = quanto recebe.
 */
export default function AcertoDosBarbeiros({
    acertos,
}: {
    acertos: AcertoDoBarbeiroData[];
}) {
    const total = acertos.reduce((soma, a) => soma + a.aReceberCentavos, 0);

    return (
        <CartaoDeGrafico
            titulo="💈 Acerto dos barbeiros"
            contexto={`a pagar no mês: ${formatarCentavos(total)}`}
            vazio={acertos.length === 0 ? 'Nenhum acerto neste mês.' : null}
        >
            <p className="text-muted-foreground text-xs">
                Quanto cada um recebe: comissão dos cortes (pela faixa de
                atendimentos) + comissão dos produtos que vendeu + caixinha −
                vales descontados da comissão.
            </p>
            <AcertoEmBarras acertos={acertos} />
            <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                {acertos.map((acerto) => (
                    <li
                        key={acerto.id}
                        className="flex flex-col gap-2 rounded-lg border p-4"
                    >
                        <div className="flex items-baseline justify-between gap-2">
                            <span className="font-medium">{acerto.nome}</span>
                            <span className="text-muted-foreground text-xs">
                                {acerto.atendimentos} atendimentos ·{' '}
                                {formatarCentavos(acerto.servicosCentavos)}
                            </span>
                        </div>
                        <dl className="flex flex-col gap-1">
                            <Parcela
                                rotulo="Comissão dos cortes"
                                centavos={acerto.comissaoServicosCentavos}
                                sinal="+"
                            />
                            <Parcela
                                rotulo="Comissão dos produtos"
                                centavos={acerto.comissaoProdutosCentavos}
                                sinal="+"
                            />
                            <Parcela
                                rotulo="Caixinha"
                                centavos={acerto.caixinhaCentavos}
                                sinal="+"
                            />
                            <Parcela
                                rotulo="Vales"
                                centavos={acerto.valesCentavos}
                                sinal="−"
                            />
                            <div className="mt-1 flex justify-between gap-2 border-t pt-2">
                                <dt className="font-semibold">Recebe</dt>
                                <dd
                                    className={cn(
                                        'text-lg font-semibold tabular-nums',
                                        corDoSaldo(acerto.aReceberCentavos),
                                    )}
                                >
                                    {formatarCentavos(acerto.aReceberCentavos)}
                                </dd>
                            </div>
                        </dl>
                    </li>
                ))}
            </ul>
        </CartaoDeGrafico>
    );
}
