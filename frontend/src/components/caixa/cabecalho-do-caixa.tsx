import RegistrarSaida from '@/components/caixa/registrar-saida';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { formatarDataPorExtenso } from '@/lib/formato';
import type { CaixaDoDiaData, ProfissionalDoValeData } from '@/types';

/** Título com a data, situação do caixa e, com o caixa aberto, o botão de registrar saída. */
export default function CabecalhoDoCaixa({
    caixa,
    podeOperar,
    profissionais,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
}) {
    const situacao = caixa.caixa;

    return (
        <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
            <Heading
                title="Caixa"
                description={formatarDataPorExtenso(caixa.data)}
            />
            {situacao !== null && (
                <div className="flex flex-wrap items-center gap-4">
                    <div className="flex flex-col gap-1 text-sm sm:items-end">
                        <Badge
                            variant={situacao.fechado ? 'outline' : 'secondary'}
                        >
                            {situacao.fechado ? 'Fechado' : 'Aberto'}
                        </Badge>
                        <span className="text-muted-foreground">
                            Aberto por {situacao.abertoPor} às{' '}
                            {situacao.abertoAs}
                            {situacao.fechado &&
                                ` · fechado por ${situacao.fechadoPor} às ${situacao.fechadoAs}`}
                        </span>
                    </div>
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
