import { diaEMes } from '@/lib/planos';
import type { TemaDoPlano } from '@/lib/tema-do-plano';
import { cn } from '@/lib/utils';
import type { LinhaDoPlanoData } from '@/types';

/**
 * Os quadradinhos dos atendimentos: cada vinda preenche um, na cor do plano, com o dia e quem
 * atendeu; os vazios mostram o número do atendimento que falta.
 */
export default function FileiraDoPlano({
    linha,
    tema,
}: {
    linha: LinhaDoPlanoData;
    tema: TemaDoPlano;
}) {
    const quadradinhos = Array.from({ length: linha.total }, (_, i) => ({
        numero: i + 1,
        uso: linha.usos[i] ?? null,
    }));

    return (
        <div className="flex flex-col gap-2.5">
            <span className="text-sm text-[#A8A08D]">
                {linha.servico} · {linha.usos.length} de {linha.total}
            </span>
            <ol className="grid grid-cols-4 gap-2.5">
                {quadradinhos.map(({ numero, uso }) => (
                    <li
                        key={numero}
                        className={cn(
                            'flex h-16 flex-col items-center justify-center gap-0.5 rounded-[14px] text-center',
                            uso === null
                                ? 'border border-dashed border-[#3A3426] text-[#7D7564]'
                                : cn('border', tema.borda, tema.fundo),
                        )}
                        aria-label={
                            uso === null
                                ? `Atendimento ${numero}: ainda não veio`
                                : `Atendimento ${numero}: ${diaEMes(uso.data)}`
                        }
                    >
                        {uso === null ? (
                            <span className="text-sm font-bold">{numero}º</span>
                        ) : (
                            <>
                                <span className="text-[15px] font-extrabold tabular-nums">
                                    {diaEMes(uso.data)}
                                </span>
                                {uso.barbeiro !== null && (
                                    <span className="max-w-full truncate px-1 text-[11px] text-[#C9C1AE]">
                                        {uso.barbeiro}
                                    </span>
                                )}
                            </>
                        )}
                    </li>
                ))}
            </ol>
        </div>
    );
}
