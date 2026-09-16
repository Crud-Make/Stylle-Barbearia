import { Form } from '@inertiajs/react';
import { SlidersHorizontal } from 'lucide-react';
import { useState } from 'react';
import AjusteController from '@/actions/App/Http/Controllers/Expositor/AjusteController';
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
import type { BebidaDoExpositorData } from '@/types';

/** Acerto de contagem (só o dono): o estoque passa a ser o que foi contado, com o motivo. */
export default function AjustarEstoque({
    bebida,
}: {
    bebida: BebidaDoExpositorData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button variant="ghost" size="sm">
                    <SlidersHorizontal />
                    Ajustar
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Ajustar {bebida.nome}</DialogTitle>
                    <DialogDescription>
                        O sistema conta {bebida.estoque}. Informe quantas
                        unidades há de fato na geladeira.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...AjusteController.store.form(bebida.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    noValidate
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <Campo
                                id="estoque"
                                rotulo="Estoque contado"
                                erro={errors.estoque}
                            >
                                <Input
                                    id="estoque"
                                    name="estoque"
                                    type="number"
                                    inputMode="numeric"
                                    min={0}
                                    defaultValue={bebida.estoque}
                                    className="h-12 text-lg"
                                />
                            </Campo>
                            <Campo
                                id="motivo"
                                rotulo="Motivo"
                                erro={errors.motivo}
                            >
                                <Input
                                    id="motivo"
                                    name="motivo"
                                    placeholder="Ex.: lata quebrada, contagem da noite"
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
                                    Salvar contagem
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
