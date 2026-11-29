import { Celula, Linha } from '@/components/cadastros/tabela';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';

/**
 * Faturou, mas o dinheiro não está na gaveta (fica fora do total): o inadimplente, que o cliente ainda
 * deve, e o corte de plano, cuja parte entrou na venda do plano.
 */
export default function LinhaAParte({
    rotulo,
    centavos,
    nota,
    cor: classe,
}: {
    rotulo: string;
    centavos: number;
    nota: string;
    cor: string;
}) {
    return (
        <Linha>
            <Celula className={classe}>{rotulo}</Celula>
            <Celula className={cn('tabular-nums', classe)}>
                {formatarCentavos(centavos)}
            </Celula>
            <Celula>{null}</Celula>
            <Celula>{null}</Celula>
            <Celula>{null}</Celula>
            <Celula className="text-muted-foreground text-xs">{nota}</Celula>
        </Linha>
    );
}
