import { Form } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';
import PlanoController from '@/actions/App/Http/Controllers/Planos/PlanoController';
import InputError from '@/components/input-error';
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
import type { ClienteDoPlanoData } from '@/types';

/**
 * Lixeira do plano: apaga o plano lançado errado, com as vindas dele, enquanto os caixas da venda e
 * das vindas estão abertos (o servidor recusa e explica se não estiverem).
 */
export default function ExcluirPlano({ plano }: { plano: ClienteDoPlanoData }) {
    const [aberto, setAberto] = useState(false);
    const vindas = plano.linhas.reduce((soma, l) => soma + l.usos.length, 0);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8 text-red-600 hover:text-red-700 dark:text-red-400"
                    aria-label={`Excluir o plano de ${plano.cliente}`}
                >
                    <Trash2 className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>
                        Excluir o plano de {plano.cliente}?
                    </DialogTitle>
                    <DialogDescription>
                        {plano.plano}
                        {vindas > 0 &&
                            ` e ${vindas === 1 ? 'a vinda marcada' : `as ${vindas} vindas marcadas`}`}
                        . A venda sai do caixa do dia e não volta.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PlanoController.destroy.form(plano.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                >
                    {({ processing, errors }) => (
                        <>
                            <InputError message={errors.assinatura} />
                            <DialogFooter className="mt-4">
                                <DialogClose asChild>
                                    <Button type="button" variant="outline">
                                        Cancelar
                                    </Button>
                                </DialogClose>
                                <Button
                                    variant="destructive"
                                    disabled={processing}
                                >
                                    {processing && <Spinner />}
                                    Excluir plano
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
