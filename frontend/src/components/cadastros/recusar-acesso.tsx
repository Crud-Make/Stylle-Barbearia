import { Form } from '@inertiajs/react';
import { useState } from 'react';
import PedidoDeAcessoController from '@/actions/App/Http/Controllers/Cadastros/PedidoDeAcessoController';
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
import type { PedidoDeAcessoData } from '@/types';

/** "Recusar": apaga a conta pendente, depois de confirmar. */
export default function RecusarAcesso({
    pedido,
}: {
    pedido: PedidoDeAcessoData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    size="sm"
                    variant="ghost"
                    className="text-red-600 hover:text-red-700 dark:text-red-400"
                >
                    Recusar
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Recusar {pedido.nome}?</DialogTitle>
                    <DialogDescription>
                        A conta {pedido.email} será apagada. Se foi engano, a
                        pessoa pode se cadastrar de novo.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PedidoDeAcessoController.destroy.form(pedido.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                >
                    {({ processing, errors }) => (
                        <div className="grid gap-4">
                            <InputError message={errors.acesso} />
                            <DialogFooter>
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
                                    Recusar e apagar conta
                                </Button>
                            </DialogFooter>
                        </div>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
