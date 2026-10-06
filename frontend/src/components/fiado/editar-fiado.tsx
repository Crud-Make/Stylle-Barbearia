import { Form } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import { useState } from 'react';
import FiadoController from '@/actions/App/Http/Controllers/Fiado/FiadoController';
import CamposDoFiado from '@/components/fiado/campos-do-fiado';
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
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { AlterarFiadoForm } from '@/schemas/fiado/fiado';
import { alterarFiadoSchema } from '@/schemas/fiado/fiado';
import type { FiadoEmAbertoData } from '@/types';

/** Botão "Editar" de um débito em aberto: corrige valor, data e descrição (o cliente fica). */
export default function EditarFiado({
    fiado,
    hoje,
}: {
    fiado: FiadoEmAbertoData;
    hoje: string;
}) {
    const [aberto, setAberto] = useState(false);
    const validacao = useSchemaValidation(alterarFiadoSchema);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button size="sm" variant="ghost">
                    <Pencil />
                    Editar
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Editar débito</DialogTitle>
                    <DialogDescription>{fiado.cliente}</DialogDescription>
                </DialogHeader>
                {aberto && (
                    <Form<AlterarFiadoForm>
                        {...FiadoController.update.form(fiado.id)}
                        {...validacao}
                        noValidate
                        options={{ preserveScroll: true }}
                        onSuccess={() => setAberto(false)}
                        className="flex flex-col gap-4"
                    >
                        {({ processing, errors }) => (
                            <>
                                <CamposDoFiado
                                    erros={errors}
                                    hoje={hoje}
                                    inicial={fiado}
                                />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="outline">
                                            Cancelar
                                        </Button>
                                    </DialogClose>
                                    <Button disabled={processing}>
                                        Salvar
                                    </Button>
                                </DialogFooter>
                            </>
                        )}
                    </Form>
                )}
            </DialogContent>
        </Dialog>
    );
}
