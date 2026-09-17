import { Form } from '@inertiajs/react';
import { Tag } from 'lucide-react';
import { useState } from 'react';
import PrecoController from '@/actions/App/Http/Controllers/Expositor/PrecoController';
import Campo from '@/components/cadastros/campo';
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
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { formatarCentavos } from '@/lib/formato';
import type { BebidaDoExpositorData } from '@/types';

/** Novo preço de uma bebida (só o dono). Vale para as próximas vendas. */
export default function AlterarPreco({
    bebida,
}: {
    bebida: BebidaDoExpositorData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button variant="ghost" size="sm">
                    <Tag />
                    Preço
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Preço de {bebida.nome}</DialogTitle>
                    <DialogDescription>
                        Hoje custa {formatarCentavos(bebida.precoCentavos)}. O
                        novo preço vale para as próximas vendas.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PrecoController.update.form(bebida.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    noValidate
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <Campo
                                id="preco"
                                rotulo="Novo preço (R$)"
                                erro={errors.preco}
                            >
                                <Input
                                    id="preco"
                                    name="preco"
                                    inputMode="decimal"
                                    defaultValue={(bebida.precoCentavos / 100)
                                        .toFixed(2)
                                        .replace('.', ',')}
                                    className="h-12 text-lg"
                                />
                            </Campo>
                            <DialogFooter>
                                <DialogClose asChild>
                                    <Button type="button" variant="outline">
                                        Cancelar
                                    </Button>
                                </DialogClose>
                                <Button disabled={processing}>
                                    {processing && <Spinner />}
                                    Salvar preço
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
