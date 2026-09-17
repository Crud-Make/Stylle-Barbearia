import CartaoDeAtendimento, {
    FormaDoAtendimento,
} from '@/components/caixa/cartao-de-atendimento';
import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { corDeEntrada } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { AtendimentoDoCaixaData } from '@/types';

const colunas = [
    'Hora',
    'Barbeiro',
    'Serviços',
    'Cliente',
    'Pagamento',
    'Caixinha',
    'Valor',
];
const VAZIO =
    'Nenhum atendimento lançado hoje. Use "Registrar atendimento" a cada cliente atendido.';

function TabelaDeAtendimentos({
    atendimentos,
}: {
    atendimentos: AtendimentoDoCaixaData[];
}) {
    return (
        <Tabela>
            <Cabecalho colunas={colunas} />
            <tbody>
                {atendimentos.length === 0 && (
                    <Vazia colunas={colunas.length} texto={VAZIO} />
                )}
                {atendimentos.map((a) => (
                    <Linha key={a.id}>
                        <Celula className="tabular-nums">
                            {a.hora ?? '—'}
                        </Celula>
                        <Celula>{a.barbeiro}</Celula>
                        <Celula>
                            {a.servicos}
                            {a.corte && ` · 💈 ${a.corte}`}
                        </Celula>
                        <Celula
                            className={
                                a.cliente === 'Sem cadastro'
                                    ? 'text-muted-foreground'
                                    : undefined
                            }
                        >
                            {a.cliente}
                        </Celula>
                        <Celula>
                            <FormaDoAtendimento forma={a.formaPagamento} />
                        </Celula>
                        <Celula
                            className={`tabular-nums ${a.caixinhaCentavos > 0 ? corDeEntrada : 'text-muted-foreground'}`}
                        >
                            {a.caixinhaCentavos > 0
                                ? formatarCentavos(a.caixinhaCentavos)
                                : '—'}
                        </Celula>
                        <Celula
                            className={`font-medium tabular-nums ${corDeEntrada}`}
                        >
                            {formatarCentavos(a.valorCentavos)}
                        </Celula>
                    </Linha>
                ))}
            </tbody>
        </Tabela>
    );
}

/** Atendimentos lançados hoje, do mais recente ao mais antigo: cartões no celular, tabela no desktop. */
export default function AtendimentosDeHoje({
    atendimentos,
}: {
    atendimentos: AtendimentoDoCaixaData[];
}) {
    const total = atendimentos.reduce((soma, a) => soma + a.valorCentavos, 0);
    const caixinha = atendimentos.reduce(
        (soma, a) => soma + a.caixinhaCentavos,
        0,
    );

    return (
        <div className="flex flex-col gap-3">
            <div className="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <h3 className="font-semibold">✂️ Atendimentos de hoje</h3>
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
                    />
                ))}
            </ul>

            <div className="hidden md:block">
                <TabelaDeAtendimentos atendimentos={atendimentos} />
            </div>
        </div>
    );
}
