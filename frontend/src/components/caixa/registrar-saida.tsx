import { ArrowUpRight } from 'lucide-react';
import { useState } from 'react';
import FormularioDeSaida from '@/components/caixa/formulario-de-saida';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { ProfissionalDoValeData } from '@/types';

/** Botão que abre o formulário de saída de dinheiro; fecha sozinho quando a saída é registrada. */
export default function RegistrarSaida({
    caixaId,
    profissionais,
}: {
    caixaId: string;
    profissionais: ProfissionalDoValeData[];
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button variant="outline">
                    <ArrowUpRight />
                    Registrar saída
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Registrar saída</DialogTitle>
                    <DialogDescription>
                        Dinheiro que saiu hoje: contas, compras ou vale. Só o
                        que for pago em dinheiro sai da gaveta.
                    </DialogDescription>
                </DialogHeader>
                <FormularioDeSaida
                    caixaId={caixaId}
                    profissionais={profissionais}
                    aoRegistrar={() => setAberto(false)}
                />
            </DialogContent>
        </Dialog>
    );
}
