import RegistrarAtendimento from '@/components/caixa/registrar-atendimento';
import RegistrarSaida from '@/components/caixa/registrar-saida';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { formatarDataPorExtenso } from '@/lib/formato';
import type {
    CaixaDoDiaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

/** Título com a data, situação do caixa e, com o caixa aberto, os botões de lançar atendimento e saída. */
export default function CabecalhoDoCaixa({
    caixa,
    podeOperar,
    profissionais,
    opcoesDeAtendimento,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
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
