import { Form } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';
import PlanoAVendaController from '@/actions/App/Http/Controllers/Planos/PlanoAVendaController';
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
import type { PlanoAVendaData } from '@/types';

/** Lixeira do "Editar plano": nunca vendido sai de vez; já vendido só sai da venda. */
export default function ApagarPlano({
    plano,
    aoApagar,
}: {
    plano: PlanoAVendaData;
    aoApagar: () => void;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    className="size-12 text-red-600 hover:text-red-700 dark:text-red-400"
                    aria-label={`Apagar ${plano.nome}`}
                >
                    <Trash2 className="size-5" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Apagar {plano.nome}?</DialogTitle>
                    <DialogDescription>
                        Se nunca foi vendido, sai de vez. Se já tem venda, só
                        sai da venda: quem comprou segue com o saldo.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PlanoAVendaController.destroy.form(plano.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => {
                        setAberto(false);
                        aoApagar();
                    }}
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
                                Apagar plano
                            </Button>
                        </DialogFooter>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
