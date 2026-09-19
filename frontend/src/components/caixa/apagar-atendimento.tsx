import { Form } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';
import AtendimentoController from '@/actions/App/Http/Controllers/Caixa/AtendimentoController';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { formatarCentavos } from '@/lib/formato';
import type { AtendimentoDoCaixaData } from '@/types';

/** Lixeira do atendimento, ao lado da canetinha: apaga o lançamento que entrou errado. */
export default function ApagarAtendimento({
    caixaId,
    atendimento,
}: {
    caixaId: string;
    atendimento: AtendimentoDoCaixaData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8 text-red-600 hover:text-red-700 dark:text-red-400"
                    aria-label={`Apagar atendimento de ${atendimento.hora ?? ''} com ${atendimento.barbeiro}`}
                >
                    <Trash2 className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Apagar lançamento?</DialogTitle>
                    <DialogDescription>
                        {atendimento.hora ?? 'Sem hora'} ·{' '}
                        {atendimento.barbeiro} · {atendimento.cliente} ·{' '}
                        {formatarCentavos(atendimento.valorCentavos)}. Ele sai
                        do caixa do dia e não volta.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...AtendimentoController.destroy.form([
                        caixaId,
                        atendimento.id,
                    ])}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                >
                    {({ processing }) => (
                        <DialogFooter>
                            <DialogClose asChild>
                                <Button type="button" variant="outline">
                                    Cancelar
                                </Button>
                            </DialogClose>
                            <Button variant="destructive" disabled={processing}>
                                {processing && <Spinner />}
                                Apagar lançamento
                            </Button>
                        </DialogFooter>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
