import { Pencil } from 'lucide-react';
import { useState } from 'react';
import FormularioDoPlano from '@/components/clientes/formulario-do-plano';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { AssinaturaAtivaData, OpcoesDoPlanoData } from '@/types';

/** Corrige um plano lançado errado: o cliente, quem vendeu e a observação. */
export default function AlterarPlano({
    plano,
    opcoes,
}: {
    plano: AssinaturaAtivaData;
    opcoes: OpcoesDoPlanoData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button variant="outline" size="sm" className="h-10 md:h-8">
                    <Pencil />
                    Alterar
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-xl">
                <DialogHeader>
                    <DialogTitle>Alterar {plano.plano}</DialogTitle>
                    <DialogDescription>
                        Corrige o cliente, quem vendeu e a observação. O saldo,
                        o valor e a validade não mudam.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDoPlano
                        plano={plano}
                        opcoes={opcoes}
                        aoSalvar={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
