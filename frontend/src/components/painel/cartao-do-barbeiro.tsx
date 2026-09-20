import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import EditarMeta from '@/components/painel/editar-meta';
import MiniBarras from '@/components/painel/graficos/mini-barras';
import ProgressoDaMeta from '@/components/painel/progresso-da-meta';
import { Badge } from '@/components/ui/badge';
import { corDeEntrada } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { diasDoBarbeiro } from '@/lib/graficos';
import type { CartaoNaTela } from '@/types';
import type { DiaDoBarbeiroData } from '@/types';

function Cabecalho({
    cartao,
    podeEditarMeta,
}: {
    cartao: CartaoNaTela;
    podeEditarMeta: boolean;
}) {
    const periodo =
        cartao.progresso === null
            ? 'Sem meta cadastrada'
            : `Meta ${cartao.progresso.periodo} · ${cartao.progresso.meta} atendimentos`;

    return (
        <div className="flex items-center justify-between gap-4">
            <div className="flex items-center gap-3">
                <FotoDoProfissional
                    nome={cartao.nome}
                    fotoUrl={cartao.fotoUrl}
                    className="size-10"
                    classeDasIniciais="text-sm font-semibold"
                />
                <div className="flex flex-col gap-0.5">
                    <span className="font-semibold">{cartao.nome}</span>
                    <span className="text-muted-foreground text-sm">
                        {periodo}
                    </span>
                </div>
            </div>
            <div className="flex items-center gap-1">
                <div className="flex flex-col items-end">
                    <span className="text-3xl leading-9 font-semibold tracking-tight">
                        {cartao.atendimentosHoje}
                    </span>
                    <span className="text-muted-foreground text-sm">
                        ✂️ cortes hoje
                    </span>
                </div>
                {podeEditarMeta && (
                    <EditarMeta
                        de={cartao.nome}
                        profissionalId={cartao.id}
                        progresso={cartao.progresso}
                    />
                )}
            </div>
        </div>
    );
}

function Distintivos({ cartao }: { cartao: CartaoNaTela }) {
    return (
        <div className="flex flex-wrap gap-2">
            <Badge variant="secondary">
                🧴 {cartao.produtosVendidosHoje}{' '}
                {cartao.produtosVendidosHoje === 1 ? 'produto' : 'produtos'}{' '}
                hoje
            </Badge>
            {cartao.faturamentoHojeCentavos !== undefined && (
                <Badge
                    variant="secondary"
                    className={
                        cartao.faturamentoHojeCentavos > 0
                            ? corDeEntrada
                            : undefined
                    }
                >
                    💰 {formatarCentavos(cartao.faturamentoHojeCentavos)} em
                    serviços
                </Badge>
            )}
        </div>
    );
}

/**
 * O dia de um barbeiro: cortes de hoje, a semana dele em barras, o progresso da meta e os
 * produtos vendidos.
 */
export default function CartaoDoBarbeiro({
    cartao,
    podeEditarMeta = false,
    porBarbeiroPorDia = [],
    data,
}: {
    cartao: CartaoNaTela;
    podeEditarMeta?: boolean;
    porBarbeiroPorDia?: DiaDoBarbeiroData[];
    data: string;
}) {
    const semana = diasDoBarbeiro(porBarbeiroPorDia, cartao.id, data).map(
        (dia) => ({
            data: dia.data,
            valor: dia.valor,
            balao: `${dia.valor} cortes`,
        }),
    );

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <Cabecalho cartao={cartao} podeEditarMeta={podeEditarMeta} />

            <MiniBarras
                pontos={semana}
                altura={36}
                rodape="cortes nos últimos 7 dias"
                metaPorDia={cartao.progresso?.metaPorDia ?? null}
            />

            <ProgressoDaMeta
                progresso={cartao.progresso}
                semMeta={
                    podeEditarMeta
                        ? 'Sem meta: toque no lápis para definir.'
                        : 'Sem meta cadastrada.'
                }
            />

            <Distintivos cartao={cartao} />
        </div>
    );
}
