import ConferenciaDoDinheiro from '@/components/caixa/conferencia-do-dinheiro';
import FecharCaixa from '@/components/caixa/fechar-caixa';
import type { CaixaDoDiaData, SituacaoDoCaixaData } from '@/types';

/** Fim do dia: a conferência do dinheiro e, aberto, o fechamento; fechado, a observação deixada. */
export default function FechamentoDoCaixa({
    caixa,
    situacao,
    podeOperar,
}: {
    caixa: CaixaDoDiaData;
    situacao: SituacaoDoCaixaData;
    podeOperar: boolean;
}) {
    return (
        <div className="grid gap-4 lg:grid-cols-2">
            <ConferenciaDoDinheiro caixa={caixa} situacao={situacao} />
            {!situacao.fechado && podeOperar && (
                <FecharCaixa
                    caixaId={situacao.id}
                    bebidasVendidas={caixa.bebidasVendidas}
                />
            )}
            {situacao.fechado && situacao.observacaoFechamento !== null && (
                <div className="bg-card rounded-xl border p-6 text-sm shadow-sm">
                    <h3 className="mb-2 font-semibold">
                        Observação do fechamento
                    </h3>
                    <p className="text-muted-foreground">
                        {situacao.observacaoFechamento}
                    </p>
                </div>
            )}
        </div>
    );
}
