import { Badge } from '@/components/ui/badge';
import { formatarDiaMes } from '@/lib/datas';
import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import type { VendaDoProdutoData } from '@/types';

/** Uma venda no modal do produto: dia e hora, quantidade, forma, valor, quem vendeu, comissão e cliente. */
export default function VendaDoProduto({
    venda,
}: {
    venda: VendaDoProdutoData;
}) {
    return (
        <li className="flex flex-col gap-1 px-4 py-3">
            <div className="flex items-center gap-3">
                <span className="text-muted-foreground w-20 text-sm tabular-nums">
                    {formatarDiaMes(venda.dia)}
                    {venda.hora !== null && ` ${venda.hora}`}
                </span>
                <span className="font-medium tabular-nums">
                    {venda.quantidade} un
                </span>
                {venda.formaPagamento !== null && (
                    <Badge variant="outline">
                        {emojiDaForma[venda.formaPagamento]}{' '}
                        {nomesDeFormaPagamento[venda.formaPagamento]}
                    </Badge>
                )}
                <span className="ml-auto font-semibold tabular-nums">
                    {formatarCentavos(venda.valorCentavos)}
                </span>
            </div>
            <p className="text-muted-foreground pl-23 text-sm">
                {venda.vendedor ?? 'Sem vendedor'}
                {venda.comissaoCentavos > 0 &&
                    ` · comissão ${formatarCentavos(venda.comissaoCentavos)}`}
                {venda.cliente !== null && ` · cliente: ${venda.cliente}`}
            </p>
        </li>
    );
}
