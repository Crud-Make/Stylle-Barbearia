import { Plus } from 'lucide-react';
import { useState } from 'react';
import FormularioDaVinda from '@/components/planos/formulario-da-vinda';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { OpcaoDeVinda } from '@/lib/planos';
import { novaChave } from '@/lib/reais-digitados';
import type { ClienteDoPlanoData, OpcaoDeBarbeiroData } from '@/types';

/**
 * Botões "+ Cabelo", "+ Barba" e "+ Cabelo e Barba" do cartão: perguntam quem atendeu e lançam a
 * vinda no caixa de hoje, paga pelo plano. O quadradinho se preenche na volta.
 */
export default function MarcarVinda({
    caixaId,
    plano,
    opcoes,
    barbeiros,
}: {
    caixaId: string;
    plano: ClienteDoPlanoData;
    opcoes: OpcaoDeVinda[];
    barbeiros: OpcaoDeBarbeiroData[];
}) {
    const [vinda, setVinda] = useState<OpcaoDeVinda | null>(null);
    const [chave, setChave] = useState('');

    function abrir(opcao: OpcaoDeVinda) {
        setChave(novaChave());
        setVinda(opcao);
    }

    return (
        <>
            <div className="flex flex-wrap gap-2">
                {opcoes.map((opcao) => (
                    <Button
                        key={opcao.rotulo}
                        variant="outline"
                        className="h-11 flex-1"
                        onClick={() => abrir(opcao)}
                    >
                        <Plus />
                        {opcao.rotulo}
                    </Button>
                ))}
            </div>
            <Dialog
                open={vinda !== null}
                onOpenChange={(aberto) => !aberto && setVinda(null)}
            >
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>
                            {plano.cliente} · {vinda?.rotulo}
                        </DialogTitle>
                        <DialogDescription>
                            Entra no caixa de hoje pago pelo {plano.plano}; quem
                            atendeu recebe a comissão.
                        </DialogDescription>
                    </DialogHeader>
                    {vinda !== null && (
                        <FormularioDaVinda
                            caixaId={caixaId}
                            plano={plano}
                            vinda={vinda}
                            chave={chave}
                            barbeiros={barbeiros}
                            aoMarcar={() => setVinda(null)}
                        />
                    )}
                </DialogContent>
            </Dialog>
        </>
    );
}
