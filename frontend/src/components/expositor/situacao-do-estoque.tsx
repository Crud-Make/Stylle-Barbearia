import { Badge } from '@/components/ui/badge';
import type { BebidaDoExpositorData } from '@/types';

/** Badge da bebida: "Sem estoque" zerada, "Repor" no mínimo ou abaixo, nada quando abastecida. */
export default function SituacaoDoEstoque({
    bebida,
}: {
    bebida: Pick<BebidaDoExpositorData, 'estoque' | 'estoqueMinimo'>;
}) {
    if (bebida.estoque === 0) {
        return <Badge variant="destructive">Sem estoque</Badge>;
    }

    if (bebida.estoque <= bebida.estoqueMinimo) {
        return (
            <Badge
                variant="outline"
                className="border-destructive/50 text-destructive"
            >
                Repor
            </Badge>
        );
    }

    return null;
}
