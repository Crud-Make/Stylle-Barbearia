import { Form } from '@inertiajs/react';
import ClienteDaAgendaController from '@/actions/App/Http/Controllers/Agenda/ClienteDaAgendaController';
import CamposRapidosDoCliente from '@/components/clientes/campos-rapidos-do-cliente';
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
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ClienteForm } from '@/schemas/cadastros/cliente';
import { clienteSchema } from '@/schemas/cadastros/cliente';
import type { ClienteParaMarcarData } from '@/types';

/**
 * Corrige nome, aniversário e WhatsApp do cliente sem sair da agenda. A correção vale para o
 * cadastro todo; os dados vêm da lista de clientes, carregada quando o diálogo abre.
 */
export default function DialogoDeEditarCliente({
    clienteId,
    clientes,
    aoFechar,
}: {
    clienteId: string | null;
    clientes: ClienteParaMarcarData[] | undefined;
    aoFechar: () => void;
}) {
    const validacao = useSchemaValidation(clienteSchema);
    const cliente = clientes?.find((c) => c.id === clienteId);
    useClientesAoAbrir(clienteId !== null, clientes !== undefined);

    return (
        <Dialog
            open={clienteId !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Editar cliente</DialogTitle>
                    <DialogDescription>
                        Muda o cadastro do cliente, não só este horário.
                    </DialogDescription>
                </DialogHeader>
                {cliente === undefined ? (
                    <p className="text-muted-foreground text-sm">
                        Carregando cliente…
                    </p>
                ) : (
                    <Form<ClienteForm>
                        key={cliente.id}
                        {...ClienteDaAgendaController.update.form(cliente.id)}
                        {...validacao}
                        options={{
                            preserveScroll: true,
                            only: ['agenda', 'clientes'],
                        }}
                        onSuccess={aoFechar}
                        noValidate
                        className="flex flex-col gap-4"
                    >
                        {({ processing, errors }) => (
                            <>
                                <CamposRapidosDoCliente
                                    id="editar-cliente"
                                    nomeDoCampo={(campo) => campo}
                                    inicial={cliente}
                                    obrigatorio={false}
                                    erros={errors}
                                />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="ghost">
                                            Voltar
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
