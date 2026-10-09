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
import type { TemaDoPlano } from '@/lib/tema-do-plano';
import { cn } from '@/lib/utils';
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
    tema,
}: {
    caixaId: string;
    plano: ClienteDoPlanoData;
    opcoes: OpcaoDeVinda[];
    barbeiros: OpcaoDeBarbeiroData[];
    tema: TemaDoPlano;
}) {
    const [vinda, setVinda] = useState<OpcaoDeVinda | null>(null);
    const [chave, setChave] = useState('');

    function abrir(opcao: OpcaoDeVinda) {
        setChave(novaChave());
        setVinda(opcao);
    }

    return (
        <>
            <div className="grid grid-cols-[repeat(auto-fit,minmax(96px,1fr))] gap-2">
                {opcoes.map((opcao) => (
                    <Button
                        key={opcao.rotulo}
                        variant="outline"
                        className={cn(
                            'h-12 rounded-xl text-sm font-bold',
                            opcao.servicoIds.length > 1
                                ? cn(
                                      'border-0 text-[#14110A] hover:opacity-90',
                                      tema.solido,
                                  )
                                : 'border-[#3A3426] bg-[#1D1A14] text-[#F3EEE2] hover:bg-[#26221A] hover:text-[#F3EEE2]',
                        )}
                        onClick={() => abrir(opcao)}
                    >
                        <Plus />
                        {opcao.servicoIds.length > 1 ? 'Os dois' : opcao.rotulo}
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
