import { Form } from '@inertiajs/react';
import ClienteDoHorarioController from '@/actions/App/Http/Controllers/Agenda/ClienteDoHorarioController';
import EscolhaDeCliente from '@/components/agenda/escolha-de-cliente';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useClientesAoAbrir } from '@/hooks/use-clientes-ao-abrir';
import type { ClienteParaMarcarData, HorarioMarcadoData } from '@/types';

/** Põe outro cliente num horário marcado: um que já é cliente ou um novo, cadastrado na hora. */
export default function DialogoDeTrocarCliente({
    horario,
    clientes,
    aoFechar,
}: {
    horario: HorarioMarcadoData | null;
    clientes: ClienteParaMarcarData[] | undefined;
    aoFechar: () => void;
}) {
    useClientesAoAbrir(horario !== null, clientes !== undefined);

    return (
        <Dialog
            open={horario !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Trocar cliente</DialogTitle>
                    <DialogDescription>
                        {horario &&
                            `${horario.inicio}–${horario.fim} · hoje com ${horario.cliente ?? 'ninguém cadastrado'}`}
                    </DialogDescription>
                </DialogHeader>
                {horario && (
                    <Form
                        {...ClienteDoHorarioController.update.form(horario.id)}
                        options={{ preserveScroll: true, only: ['agenda'] }}
                        onSuccess={aoFechar}
                        className="flex flex-col gap-4"
                    >
                        {({ processing, errors }) => (
                            <>
                                <EscolhaDeCliente
                                    clientes={clientes}
                                    erro={errors.cliente_id}
                                    errosDoNovo={{
                                        nome: errors['cliente_novo.nome'],
                                        aniversario:
                                            errors['cliente_novo.aniversario'],
                                        telefone:
                                            errors['cliente_novo.telefone'],
                                        cidade: errors['cliente_novo.cidade'],
                                    }}
                                />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="ghost">
                                            Voltar
                                        </Button>
                                    </DialogClose>
                                    <Button disabled={processing}>
                                        Trocar cliente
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
