import { Form, Head, Link } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import CamposDoCliente from '@/components/clientes/campos-do-cliente';
import { Button } from '@/components/ui/button';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ClienteForm } from '@/schemas/cadastros/cliente';
import { clienteSchema, novoClienteSchema } from '@/schemas/cadastros/cliente';
import type { ClienteData } from '@/types';

export default function FormularioDeCliente({
    cliente,
}: {
    cliente: ClienteData | null;
}) {
    const validacao = useSchemaValidation(
        cliente === null ? novoClienteSchema : clienteSchema,
    );
    const titulo = cliente === null ? 'Novo cliente' : 'Editar cliente';

    return (
        <>
            <Head title={titulo} />

            <div className="mx-auto flex w-full max-w-2xl flex-col gap-4 p-4 md:gap-6 md:p-6">
                <div className="flex flex-col gap-0.5">
                    <h2 className="text-xl font-semibold tracking-tight">
                        {titulo}
                    </h2>
                    <p className="text-muted-foreground text-sm">
                        {cliente === null
                            ? 'Nome e aniversário são obrigatórios. O resto dá para completar depois.'
                            : cliente.nome}
                    </p>
                </div>

                <Form<ClienteForm>
                    {...(cliente === null
                        ? ClienteController.store.form()
                        : ClienteController.update.form(cliente.id))}
                    {...validacao}
                    noValidate
                    className="bg-card flex flex-col rounded-xl border shadow-sm"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="flex flex-col gap-6 p-4 md:p-6">
                                <CamposDoCliente
                                    cliente={cliente}
                                    erros={errors}
                                />
                            </div>
                            <div className="flex flex-col-reverse gap-2 border-t p-4 sm:flex-row sm:justify-end md:px-6">
                                <Button
                                    variant="ghost"
                                    asChild
                                    className="h-11 sm:h-9"
                                >
                                    <Link href={ClienteController.index()}>
                                        Cancelar
                                    </Link>
                                </Button>
                                <Button
                                    disabled={processing}
                                    className="h-11 sm:h-9"
                                >
                                    {cliente === null
                                        ? 'Cadastrar cliente'
                                        : 'Salvar alterações'}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

FormularioDeCliente.layout = {
    breadcrumbs: [{ title: 'Clientes', href: ClienteController.index() }],
};
