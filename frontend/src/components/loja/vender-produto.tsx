import { ShoppingBag } from 'lucide-react';
import { useState } from 'react';
import FormularioDaVenda from '@/components/loja/formulario-da-venda';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useMarca } from '@/hooks/use-marca';
import { novaChave } from '@/lib/reais-digitados';
import type { OpcaoDeClienteData, OpcoesDaLojaData } from '@/types';

/** Botão do caixa aberto: abre o carrinho da loja com uma chave nova a cada venda. */
export default function VenderProduto({
    caixaId,
    loja,
    clientes,
}: {
    caixaId: string;
    loja: OpcoesDaLojaData;
    clientes: OpcaoDeClienteData[];
}) {
    const [aberto, setAberto] = useState(false);
    const [chave, setChave] = useState('');
    const marca = useMarca();

    function mudar(abrir: boolean) {
        if (abrir) {
            setChave(novaChave());
        }

        setAberto(abrir);
    }

    return (
        <Dialog open={aberto} onOpenChange={mudar}>
            <DialogTrigger asChild>
                <Button
                    variant="outline"
                    size="lg"
                    className="h-12 w-full text-base sm:w-auto"
                >
                    <ShoppingBag className="size-5" />
                    Vender produto
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>
                        {marca.nome} Shop · vender produto
                    </DialogTitle>
                    <DialogDescription>
                        Toque nos produtos, confira o carrinho e diga quem
                        vendeu.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDaVenda
                        key={chave}
                        caixaId={caixaId}
                        chave={chave}
                        loja={loja}
                        clientes={clientes}
                        aoVender={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
