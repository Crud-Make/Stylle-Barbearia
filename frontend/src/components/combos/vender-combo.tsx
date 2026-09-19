import { Ticket } from 'lucide-react';
import { useState } from 'react';
import FormularioDoCombo from '@/components/combos/formulario-do-combo';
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
import type {
    ComboData,
    OpcaoDeClienteData,
    VendedorDaLojaData,
} from '@/types';

/** Botão do caixa aberto: vende um combo do Clube de Vantagens a um cliente. */
export default function VenderCombo({
    caixaId,
    combos,
    clientes,
    vendedores,
}: {
    caixaId: string;
    combos: ComboData[];
    clientes: OpcaoDeClienteData[];
    vendedores: VendedorDaLojaData[];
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
                    variant="outline"
                    size="lg"
                    className="h-12 w-full text-base sm:w-auto"
                >
                    <Ticket className="size-5" />
                    Vender combo
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Clube de Vantagens · vender combo</DialogTitle>
                    <DialogDescription>
                        O saldo fica no nome do cliente e é usado nas próximas
                        visitas.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDoCombo
                        key={chave}
                        caixaId={caixaId}
                        chave={chave}
                        combos={combos}
                        clientes={clientes}
                        vendedores={vendedores}
                        aoVender={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
