import { cn } from '@/lib/utils';
import { esperaDoPix } from '@/lib/pix';
import type { HorarioMarcadoData } from '@/types';

/**
 * Texto do cliente marcado na grade: hora, nome com a situação e, se couber (mais de uma faixa),
 * o corte do cardápio escolhido ou os serviços. Numa faixa só, o 💈 avisa que tem corte escolhido.
 * O 🔗 marca quem se agendou sozinho pelo link e o 🎂, aniversário do cliente na semana. O ⏳ é o
 * horário guardado esperando o Pix do link, e o 💳, o que já foi pago por lá.
 */
export default function TextoDoHorario({
    horario,
    faixas,
    cliente,
}: {
    horario: HorarioMarcadoData;
    faixas: number;
    cliente: string;
}) {
    return (
        <div
            className={cn(
                'min-w-0 flex-1',
                faixas === 1
                    ? 'flex items-baseline gap-1.5'
                    : 'flex flex-col gap-0.5',
            )}
        >
            <span className="text-muted-foreground shrink-0 tabular-nums">
                {faixas === 1
                    ? horario.inicio
                    : `${horario.inicio}–${horario.fim}`}
            </span>
            <span
                className={cn(
                    'text-foreground truncate font-medium',
                    horario.status === 'faltou' &&
                        'text-muted-foreground line-through',
                )}
            >
                {horario.status === 'atendido' && '✅ '}
                {horario.status === 'faltou' && '❌ '}
                {horario.status === 'aguardando_pagamento' && '⏳ '}
                {cliente}
                {horario.aniversarioNaSemana && (
                    <span title="Aniversário nesta semana"> 🎂</span>
                )}
                {horario.origem === 'link' && (
                    <span title="Marcado pelo cliente no link"> 🔗</span>
                )}
                {horario.pagoNoLink && (
                    <span title="Pago no Pix pelo link"> 💳</span>
                )}
                {horario.corte && faixas === 1 && ' 💈'}
            </span>
            {faixas > 1 && (
                <span className="text-muted-foreground truncate">
                    {horario.status === 'faltou'
                        ? 'Faltou'
                        : horario.status === 'aguardando_pagamento'
                          ? esperaDoPix(horario.reservadoAte)
                          : horario.corte
                            ? `💈 ${horario.corte}`
                            : horario.servicos}
                </span>
            )}
        </div>
    );
}
