import {
    BarraDeitada,
    CartaoDeGrafico,
} from '@/components/financeiro/pecas-do-grafico';
import { formatarCentavos } from '@/lib/formato';
import { desempenho } from '@/lib/graficos';
import type { BarbeiroNoCaixaData } from '@/types';

/** Quanto cada barbeiro fez hoje em serviços pagos, de quem mais para quem menos. */
export default function PorBarbeiroNoDia({
    barbeiros,
}: {
    barbeiros: BarbeiroNoCaixaData[];
}) {
    const maior = Math.max(0, ...barbeiros.map((b) => b.valorCentavos));

    return (
        <CartaoDeGrafico
            titulo="Por barbeiro hoje"
            contexto="serviços, sem a caixinha"
            vazio={barbeiros.length === 0 ? 'Nenhum atendimento ainda.' : null}
        >
            <ul className="flex flex-col gap-3">
                {barbeiros.map((barbeiro) => (
                    <BarraDeitada
                        key={barbeiro.nome}
                        rotulo={barbeiro.nome}
                        detalhe={`${barbeiro.atendimentos} ${barbeiro.atendimentos === 1 ? 'atendimento' : 'atendimentos'}`}
                        valor={formatarCentavos(barbeiro.valorCentavos)}
                        parte={barbeiro.valorCentavos}
                        regua={maior}
                        cor={desempenho.bateu}
                    />
                ))}
            </ul>
        </CartaoDeGrafico>
    );
}
