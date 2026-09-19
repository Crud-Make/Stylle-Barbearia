import RegistrarAtendimento from '@/components/caixa/registrar-atendimento';
import RegistrarSaida from '@/components/caixa/registrar-saida';
import VendasDoCaixa from '@/components/caixa/vendas-do-caixa';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { formatarDataPorExtenso } from '@/lib/formato';
import type {
    BebidaDoExpositorData,
    CaixaDoDiaData,
    ComboData,
    OpcoesDaLojaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

/** Título com a data, situação do caixa e, com o caixa aberto, os botões de lançar atendimento, bebida, produto da loja e saída. */
export default function CabecalhoDoCaixa({
    caixa,
    podeOperar,
    profissionais,
    opcoesDeAtendimento,
    bebidas,
    loja,
    combos,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
    bebidas: BebidaDoExpositorData[] | null;
    loja: OpcoesDaLojaData | null;
    combos: ComboData[] | null;
}) {
    const situacao = caixa.caixa;

    return (
        <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
            <Heading
                title="💰 Caixa"
                description={formatarDataPorExtenso(caixa.data)}
            />
            {situacao !== null && (
                <div className="flex flex-wrap items-center gap-4">
                    <div className="flex flex-col gap-1 text-sm sm:items-end">
                        <Badge
                            variant={situacao.fechado ? 'outline' : 'secondary'}
                        >
                            {situacao.fechado ? '🔒 Fechado' : '🟢 Aberto'}
                        </Badge>
                        <span className="text-muted-foreground">
                            Aberto por {situacao.abertoPor} às{' '}
                            {situacao.abertoAs}
                            {situacao.fechado &&
                                ` · fechado por ${situacao.fechadoPor} às ${situacao.fechadoAs}`}
                        </span>
                    </div>
                    {!situacao.fechado && opcoesDeAtendimento !== null && (
                        <RegistrarAtendimento
                            caixaId={situacao.id}
                            opcoes={opcoesDeAtendimento}
                        />
                    )}
                    {!situacao.fechado && (
                        <VendasDoCaixa
                            caixaId={situacao.id}
                            bebidas={bebidas}
                            loja={loja}
                            combos={combos}
                            clientes={opcoesDeAtendimento?.clientes ?? []}
                        />
                    )}
                    {!situacao.fechado && podeOperar && (
                        <RegistrarSaida
                            caixaId={situacao.id}
                            profissionais={profissionais}
                        />
                    )}
                </div>
            )}
        </div>
    );
}
