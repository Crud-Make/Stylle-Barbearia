import { UserPlus } from 'lucide-react';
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
import type { ComboData, OpcoesDoPlanoData } from '@/types';

/** Botão da aba Planos: põe um cliente no plano; o valor entra no caixa de hoje. */
export default function RegistrarNoPlano({
    caixaId,
    combos,
    opcoes,
}: {
    caixaId: string;
    combos: ComboData[];
    opcoes: OpcoesDoPlanoData;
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
                    <UserPlus className="size-5" />
                    Registrar cliente no plano
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Registrar cliente no plano</DialogTitle>
                    <DialogDescription>
                        O valor entra no caixa de hoje; as vindas aparecem nos
                        quadradinhos.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDoCombo
                        key={chave}
                        caixaId={caixaId}
                        chave={chave}
                        combos={combos}
                        clientes={opcoes.clientes}
                        vendedores={opcoes.vendedores}
                        aoVender={() => setAberto(false)}
                        naAbaPlanos
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
