import EditarPrazo from '@/components/planos/editar-prazo';
import ExcluirPlano from '@/components/planos/excluir-plano';
import FileiraDoPlano from '@/components/planos/fileira-do-plano';
import MarcarVinda from '@/components/planos/marcar-vinda';
import RelogioDoPlano from '@/components/planos/relogio-do-plano';
import { formatarData } from '@/lib/formato';
import { emojiDoPlano, opcoesDeVinda } from '@/lib/planos';
import type { ClienteDoPlanoData, OpcaoDeBarbeiroData } from '@/types';

/**
 * Um cliente na aba Planos: nome, plano e o reloginho em cima, os quadradinhos de cada serviço e,
 * com o caixa de hoje aberto, os botões para marcar a vinda.
 */
export default function CartaoDoPlano({
    plano,
    caixaId,
    barbeiros,
}: {
    plano: ClienteDoPlanoData;
    caixaId: string | null;
    barbeiros: OpcaoDeBarbeiroData[];
}) {
    const opcoes = opcoesDeVinda(plano.servicos, plano.mensal);

    return (
        <li className="bg-card flex flex-col gap-4 rounded-xl border p-4 shadow-xs">
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 flex-col gap-1">
                    <span className="truncate text-lg font-semibold">
                        {plano.cliente}
                    </span>
                    <span className="flex flex-wrap items-center gap-2 text-sm">
                        <span className="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-white">
                            {emojiDoPlano(plano.plano)} {plano.plano}
                        </span>
                        <span className="text-muted-foreground">
                            desde {formatarData(plano.inicio)}
                            {plano.validoAte !== null &&
                                ` · vence ${formatarData(plano.validoAte)}`}
                        </span>
                    </span>
                </div>
                <div className="flex shrink-0 items-center gap-1">
                    <RelogioDoPlano diasRestantes={plano.diasRestantes} />
                    <EditarPrazo plano={plano} />
                    {caixaId !== null && <ExcluirPlano plano={plano} />}
                </div>
            </div>

            <div className="grid gap-3">
                {plano.linhas.map((linha) => (
                    <FileiraDoPlano key={linha.servico} linha={linha} />
                ))}
            </div>

            {caixaId !== null && opcoes.length > 0 && (
                <MarcarVinda
                    caixaId={caixaId}
                    plano={plano}
                    opcoes={opcoes}
                    barbeiros={barbeiros}
                />
            )}
            {opcoes.length === 0 && (
                <p className="text-muted-foreground text-sm">
                    ✅ Usou tudo do plano.
                </p>
            )}
        </li>
    );
}
