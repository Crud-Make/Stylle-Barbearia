import { Badge } from '@/components/ui/badge';
import { progressoDaFidelidade } from '@/lib/fidelidade';
import type { FidelidadeData } from '@/types';

/** Atendimentos do mês rumo ao corte grátis e o destaque de quem já ganhou. */
export default function FidelidadeDoCliente({
    fidelidade,
}: {
    fidelidade: FidelidadeData;
}) {
    return (
        <div className="flex flex-wrap items-center gap-2 text-sm">
            <span className="text-muted-foreground tabular-nums">
                <span aria-hidden>🎟️ </span>
                {progressoDaFidelidade(fidelidade)}
            </span>
            {fidelidade.ganhouCorte && (
                <Badge>
                    <span aria-hidden>🎁</span>
                    Ganhou um corte grátis
                </Badge>
            )}
        </div>
    );
}
