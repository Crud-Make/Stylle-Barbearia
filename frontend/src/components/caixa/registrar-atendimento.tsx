import { Plus } from 'lucide-react';
import { useState } from 'react';
import FormularioDeAtendimento from '@/components/caixa/formulario-de-atendimento';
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
import type { OpcoesDeAtendimentoData } from '@/types';

/** Botão principal do caixa aberto: abre o lançamento de um atendimento com chave nova. */
export default function RegistrarAtendimento({
    caixaId,
    opcoes,
}: {
    caixaId: string;
    opcoes: OpcoesDeAtendimentoData;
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
                    <Plus className="size-5" />
                    Registrar atendimento
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Registrar atendimento</DialogTitle>
                    <DialogDescription>
                        Quem atendeu, o que foi feito e como o cliente pagou.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <FormularioDeAtendimento
                        key={chave}
                        caixaId={caixaId}
                        chave={chave}
                        opcoes={opcoes}
                        aoRegistrar={() => setAberto(false)}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
