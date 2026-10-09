import { formatarData } from '@/lib/formato';
import { corDoPrazo, restanteDoPrazo } from '@/lib/tema-do-plano';
import { cn } from '@/lib/utils';
import type { ClienteDoPlanoData } from '@/types';

/** Os dias que faltam em destaque e a barra do prazo, que esquenta perto do fim. */
export default function PrazoDoPlano({ plano }: { plano: ClienteDoPlanoData }) {
    const cor = corDoPrazo(plano.diasRestantes);
    const restante = restanteDoPrazo(
        plano.inicio,
        plano.validoAte,
        plano.diasRestantes,
    );

    return (
        <div className="flex flex-col gap-2.5">
            <div className="flex items-end justify-between gap-3">
                <span className="text-sm text-[#A8A08D]">
                    desde {formatarData(plano.inicio)}
                    {plano.validoAte !== null &&
                        ` · vence ${formatarData(plano.validoAte)}`}
                </span>
                <span className="flex items-baseline gap-1.5">
                    <span
                        className={cn(
                            'font-display text-3xl leading-none font-bold tabular-nums',
                            cor.texto,
                        )}
                    >
                        {plano.diasRestantes === null
                            ? '∞'
                            : Math.max(0, plano.diasRestantes)}
                    </span>
                    <span className="text-xs text-[#A8A08D]">
                        {plano.diasRestantes === 0
                            ? 'vence hoje'
                            : 'dias restantes'}
                    </span>
                </span>
            </div>
            <div className="h-1.5 overflow-hidden rounded-full bg-[#241F16]">
                <div
                    className={cn('h-full rounded-full', cor.barra)}
                    style={{ width: `${restante}%` }}
                />
            </div>
        </div>
    );
}
