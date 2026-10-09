import type { EdicaoDoCaixa } from '@/components/caixa/alterar-atendimento';
import CartaoDeAtendimento from '@/components/caixa/cartao-de-atendimento';
import TabelaDeAtendimentos, {
    VAZIO,
} from '@/components/caixa/tabela-de-atendimentos';
import { corDeEntrada } from '@/lib/cores';
import { valorComPlano } from '@/lib/combo';
import { formatarCentavos } from '@/lib/formato';
import type { AtendimentoDoCaixaData } from '@/types';

/**
 * Atendimentos lançados hoje, do mais recente ao mais antigo: cartões no celular, tabela no desktop.
 * Com o caixa aberto e quem opera, cada um ganha a canetinha para corrigir.
 */
export default function AtendimentosDeHoje({
    atendimentos,
    edicao,
}: {
    atendimentos: AtendimentoDoCaixaData[];
    edicao: EdicaoDoCaixa | null;
}) {
    // Com a parte do plano de cada corte, como o faturamento.
    const total = atendimentos.reduce((soma, a) => soma + valorComPlano(a), 0);
    const caixinha = atendimentos.reduce(
        (soma, a) => soma + a.caixinhaCentavos,
        0,
    );

    return (
        <div className="flex flex-col gap-3">
            <div className="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <h3 className="font-semibold">✂️ Atendimentos do dia</h3>
                <span className="text-muted-foreground text-sm tabular-nums">
                    {atendimentos.length}{' '}
                    {atendimentos.length === 1 ? 'atendimento' : 'atendimentos'}{' '}
                    ·{' '}
                    <span className={`font-semibold ${corDeEntrada}`}>
                        {formatarCentavos(total)}
                    </span>
                    {caixinha > 0 &&
                        ` + ${formatarCentavos(caixinha)} de caixinha`}
                </span>
            </div>

            <ul className="flex flex-col gap-2 md:hidden">
                {atendimentos.length === 0 && (
                    <li className="text-muted-foreground rounded-xl border px-4 py-8 text-center text-sm">
                        {VAZIO}
                    </li>
                )}
                {atendimentos.map((atendimento) => (
                    <CartaoDeAtendimento
                        key={atendimento.id}
                        atendimento={atendimento}
                        edicao={edicao}
                    />
                ))}
            </ul>

            <div className="hidden md:block">
                <TabelaDeAtendimentos
                    atendimentos={atendimentos}
                    edicao={edicao}
                />
            </div>
        </div>
    );
}
