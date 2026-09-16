import { PackagePlus } from 'lucide-react';
import { useState } from 'react';
import FormularioDeReposicao from '@/components/expositor/formulario-de-reposicao';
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

/** Botão de reposição (dono e atendente); cada abertura gera uma chave nova. */
export default function ReporExpositor({
    bebidas,
}: {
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
                <Button size="lg" className="h-12 w-full text-base sm:w-auto">
                    <PackagePlus className="size-5" />
                    Repor
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>Repor expositor</DialogTitle>
                    <DialogDescription>
                        Quantas unidades de cada bebida entraram na geladeira.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDeReposicao
                        key={chave}
                        chave={chave}
                        bebidas={bebidas}
                        aoRepor={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
