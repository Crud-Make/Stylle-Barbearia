import { ChevronLeft, ChevronRight } from 'lucide-react';
import MovimentosDoProduto from '@/components/loja/movimentos-do-produto';
import VendaDoProduto from '@/components/loja/venda-do-produto';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { formatarMes, hojeIso, somarMeses } from '@/lib/datas';
import { emojiDoProduto } from '@/lib/emojis';
import { formatarCentavos } from '@/lib/formato';
import type { VendasDoProdutoData } from '@/types';

/** Anda um mês para trás ou para a frente dentro do modal, até o mês de hoje. */
function MesDasVendas({
    mes,
    aoTrocar,
}: {
    mes: string;
    aoTrocar: (mes: string) => void;
}) {
    return (
        <div className="flex items-center justify-between rounded-md border">
            <Button
                variant="ghost"
                size="icon"
                aria-label="Mês anterior"
                onClick={() => aoTrocar(somarMeses(mes, -1))}
            >
                <ChevronLeft />
            </Button>
            <span className="text-sm font-medium">{formatarMes(mes)}</span>
            <Button
                variant="ghost"
                size="icon"
                aria-label="Mês seguinte"
                onClick={() => aoTrocar(somarMeses(mes, 1))}
                disabled={mes >= hojeIso().slice(0, 7)}
            >
                <ChevronRight />
            </Button>
        </div>
    );
}

/** O conteúdo do modal: totais do mês, cada venda e as entradas e saídas de estoque. */
function ConteudoDasVendas({
    vendas,
    aoTrocarMes,
}: {
    vendas: VendasDoProdutoData;
    aoTrocarMes: (mes: string) => void;
}) {
    return (
        <div className="flex flex-col gap-4">
            <MesDasVendas mes={vendas.mes} aoTrocar={aoTrocarMes} />
            <p className="text-sm">
                <strong className="tabular-nums">
                    {vendas.vendidos}{' '}
                    {vendas.vendidos === 1 ? 'vendida' : 'vendidas'}
                </strong>{' '}
                · {formatarCentavos(vendas.totalCentavos)}
                {vendas.comissaoCentavos > 0 &&
                    ` · comissão paga ${formatarCentavos(vendas.comissaoCentavos)}`}
            </p>
            {vendas.vendas.length === 0 ? (
                <p className="text-muted-foreground rounded-lg border border-dashed p-6 text-center text-sm">
                    Nenhuma venda neste mês.
                </p>
            ) : (
                <ul className="divide-y rounded-lg border">
                    {vendas.vendas.map((venda) => (
                        <VendaDoProduto key={venda.id} venda={venda} />
                    ))}
                </ul>
            )}
            <MovimentosDoProduto
                movimentos={vendas.movimentos}
                estoque={vendas.estoque}
            />
        </div>
    );
}

/**
 * Modal do dono com o que saiu de um produto da loja no mês. Enquanto a recarga do produto ou do
 * mês não chega, mostra o esqueleto em vez dos dados do produto anterior.
 */
export default function DialogoDeVendasDoProduto({
    nome,
    vendas,
    carregando,
    aoFechar,
    aoTrocarMes,
}: {
    nome: string | null;
    vendas: VendasDoProdutoData | null;
    carregando: boolean;
    aoFechar: () => void;
    aoTrocarMes: (mes: string) => void;
}) {
    return (
        <Dialog
            open={nome !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>
                        {emojiDoProduto(nome ?? '')} {nome}
                    </DialogTitle>
                    <DialogDescription>
                        O que saiu deste produto no mês.
                    </DialogDescription>
                </DialogHeader>
                {vendas === null || carregando ? (
                    <div className="flex animate-pulse flex-col gap-3">
                        <div className="bg-muted h-9 rounded-md" />
                        <div className="bg-muted h-5 w-2/3 rounded" />
                        <div className="bg-muted h-32 rounded-lg" />
                    </div>
                ) : (
                    <ConteudoDasVendas
                        vendas={vendas}
                        aoTrocarMes={aoTrocarMes}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
