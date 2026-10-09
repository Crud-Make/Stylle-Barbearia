import EditarPrazo from '@/components/planos/editar-prazo';
import ExcluirPlano from '@/components/planos/excluir-plano';
import FileiraDoPlano from '@/components/planos/fileira-do-plano';
import MarcarVinda from '@/components/planos/marcar-vinda';
import PrazoDoPlano from '@/components/planos/prazo-do-plano';
import { opcoesDeVinda } from '@/lib/planos';
import { temaDoPlano } from '@/lib/tema-do-plano';
import { cn } from '@/lib/utils';
import type { ClienteDoPlanoData, OpcaoDeBarbeiroData } from '@/types';

/**
 * Um cliente na aba Planos: inicial na cor do plano, nome e selo, os dias que faltam com a barra do
 * prazo, os quadradinhos dos atendimentos e, com o caixa de hoje aberto, os botões da vinda.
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
    const opcoes = opcoesDeVinda(plano.servicos);
    const tema = temaDoPlano(plano.plano);

    return (
        <li className="flex flex-col gap-5 rounded-[22px] border border-[#2A2519] bg-[#15130F] p-6">
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 items-center gap-3.5">
                    <span
                        className={cn(
                            'font-display flex size-13 shrink-0 items-center justify-center rounded-full border-2 bg-[#1D1A14] text-xl font-bold',
                            tema.borda,
                            tema.texto,
                        )}
                    >
                        {plano.cliente.trim().charAt(0).toUpperCase()}
                    </span>
                    <div className="flex min-w-0 flex-col gap-1.5">
                        <span className="truncate text-lg font-extrabold">
                            {plano.cliente}
                        </span>
                        <span
                            className={cn(
                                'self-start rounded-full px-2.5 py-1 text-[11px] font-extrabold tracking-[0.18em] uppercase',
                                tema.fundo,
                                tema.texto,
                            )}
                        >
                            {plano.plano}
                        </span>
                    </div>
                </div>
                <div className="flex shrink-0 items-center gap-0.5 text-[#A8A08D]">
                    <EditarPrazo plano={plano} />
                    {caixaId !== null && <ExcluirPlano plano={plano} />}
                </div>
            </div>

            <PrazoDoPlano plano={plano} />

            {plano.linhas.map((linha) => (
                <FileiraDoPlano key={linha.servico} linha={linha} tema={tema} />
            ))}

            {caixaId !== null && opcoes.length > 0 && (
                <MarcarVinda
                    caixaId={caixaId}
                    plano={plano}
                    opcoes={opcoes}
                    barbeiros={barbeiros}
                    tema={tema}
                />
            )}
            {opcoes.length === 0 && (
                <p className="text-sm text-[#A8A08D]">
                    ✓ Usou todos os atendimentos do plano.
                </p>
            )}
        </li>
    );
}
