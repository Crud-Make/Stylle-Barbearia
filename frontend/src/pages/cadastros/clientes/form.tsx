import { Form, Head, Link } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import Campo from '@/components/cadastros/campo';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteForm } from '@/schemas/cadastros/cliente';
import { clienteSchema } from '@/schemas/cadastros/cliente';
import type { ClienteData } from '@/types';

export default function FormularioDeCliente({
    cliente,
}: {
    cliente: ClienteData | null;
}) {
    const validacao = useSchemaValidation(clienteSchema);
    const titulo = cliente === null ? 'Novo cliente' : 'Editar cliente';

    return (
        <>
            <Head title={titulo} />

            <div className="flex max-w-xl flex-col gap-6 p-4 [&>header]:mb-0">
                <Heading title={titulo} />

                <Form<ClienteForm>
                    {...(cliente === null
                        ? ClienteController.store.form()
                        : ClienteController.update.form(cliente.id))}
                    {...validacao}
                    noValidate
                    className="flex flex-col gap-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <Campo id="nome" rotulo="Nome" erro={errors.nome}>
                                <Input
                                    id="nome"
                                    name="nome"
                                    defaultValue={cliente?.nome}
                                    required
                                    autoFocus
                                />
                            </Campo>

                            <Campo
                                id="telefone"
                                rotulo="Telefone (opcional)"
                                dica="Com DDD. Não pode ser o mesmo de outro cliente."
                                erro={errors.telefone}
                            >
                                <Input
                                    id="telefone"
                                    name="telefone"
                                    type="tel"
                                    inputMode="tel"
                                    autoComplete="off"
                                    placeholder="(61) 99999-8888"
                                    defaultValue={
                                        cliente?.telefone === null ||
                                        cliente === null
                                            ? ''
                                            : formatarTelefone(cliente.telefone)
                                    }
                                />
                            </Campo>

                            <Campo
                                id="observacao"
                                rotulo="Observação (opcional)"
                                erro={errors.observacao}
                            >
                                <textarea
                                    id="observacao"
                                    name="observacao"
                                    rows={3}
                                    defaultValue={cliente?.observacao ?? ''}
                                    className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
                                />
                            </Campo>

                            <div className="flex items-center gap-3">
                                <Button disabled={processing}>Salvar</Button>
                                <Button variant="ghost" asChild>
                                    <Link href={ClienteController.index()}>
                                        Cancelar
                                    </Link>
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
