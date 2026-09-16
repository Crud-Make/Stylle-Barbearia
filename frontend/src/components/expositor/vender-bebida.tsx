import { CupSoda } from 'lucide-react';
import { useState } from 'react';
import FormularioDeVenda from '@/components/expositor/formulario-de-venda';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { novaChave } from '@/lib/reais-digitados';
import type { BebidaDoExpositorData } from '@/types';

/** Botão do caixa aberto que vende bebida do expositor; cada abertura gera uma chave nova. */
export default function VenderBebida({
    caixaId,
    bebidas,
}: {
    caixaId: string;
    bebidas: BebidaDoExpositorData[];
}) {
    const [aberto, setAberto] = useState(false);
    const [chave, setChave] = useState('');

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
                    size="lg"
                    variant="outline"
                    className="h-12 w-full text-base sm:w-auto"
                >
                    <CupSoda className="size-5" />
                    Vender bebida
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Vender bebida</DialogTitle>
                    <DialogDescription>
                        Bebida do expositor, quantidade e como o cliente pagou.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDeVenda
                        key={chave}
                        caixaId={caixaId}
                        chave={chave}
                        bebidas={bebidas}
                        aoVender={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
