import { Form, Head, Link } from '@inertiajs/react';
import { Search } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteData, Paginacao } from '@/types';

export default function Clientes({
    clientes,
    busca,
    podeGerenciar,
}: {
    clientes: Paginacao<ClienteData>;
    busca: string;
    podeGerenciar: boolean;
}) {
    const colunas = ['Nome', 'Telefone', 'Observação'];

    if (podeGerenciar) {
        colunas.push('');
    }

    return (
        <>
            <Head title="Clientes" />

            <div className="flex flex-col gap-6 p-4">
                <CabecalhoDaLista
                    titulo="Clientes"
                    descricao="Quem já passou pela barbearia. O telefone é opcional."
                    novo={
                        podeGerenciar
                            ? {
                                  rotulo: 'Novo cliente',
                                  href: ClienteController.create(),
                              }
                            : null
                    }
                />

                <Form
                    {...ClienteController.index.form()}
                    options={{ preserveState: true, replace: true }}
                    className="flex max-w-md gap-2"
                    role="search"
                >
                    <Input
                        name="busca"
                        defaultValue={busca}
                        placeholder="Buscar por nome ou telefone"
                        aria-label="Buscar por nome ou telefone"
                    />
                    <Button type="submit" variant="secondary">
                        <Search />
                        Buscar
                    </Button>
                </Form>

                <Tabela>
                    <Cabecalho colunas={colunas} />
                    <tbody>
                        {clientes.data.length === 0 && (
                            <Vazia
                                colunas={colunas.length}
                                texto={
                                    busca === ''
                                        ? 'Nenhum cliente cadastrado.'
                                        : `Nenhum cliente encontrado para "${busca}".`
                                }
                            />
                        )}
                        {clientes.data.map((cliente) => (
                            <Linha key={cliente.id}>
                                <Celula className="font-medium">
                                    {cliente.nome}
                                </Celula>
                                <Celula className="whitespace-nowrap tabular-nums">
                                    {cliente.telefone === null
                                        ? '—'
                                        : formatarTelefone(cliente.telefone)}
                                </Celula>
                                <Celula className="text-muted-foreground">
                                    {cliente.observacao ?? ''}
                                </Celula>
                                {podeGerenciar && (
                                    <Celula className="text-right">
                                        <Link
                                            href={ClienteController.edit(
                                                cliente.id,
                                            )}
                                            className="font-medium underline-offset-4 hover:underline"
                                        >
                                            Editar
                                        </Link>
                                    </Celula>
                                )}
                            </Linha>
                        ))}
                    </tbody>
                </Tabela>

                {clientes.last_page > 1 && (
                    <nav
                        aria-label="Páginas"
                        className="flex items-center justify-between gap-4 text-sm"
                    >
                        <span className="text-muted-foreground">
                            {clientes.from}–{clientes.to} de {clientes.total}
                        </span>
                        <div className="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                disabled={clientes.prev_page_url === null}
                                asChild={clientes.prev_page_url !== null}
                            >
                                {clientes.prev_page_url === null ? (
                                    <span>Anterior</span>
                                ) : (
                                    <Link
                                        href={clientes.prev_page_url}
                                        preserveState
                                    >
                                        Anterior
                                    </Link>
                                )}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                disabled={clientes.next_page_url === null}
                                asChild={clientes.next_page_url !== null}
                            >
                                {clientes.next_page_url === null ? (
                                    <span>Próxima</span>
                                ) : (
                                    <Link
                                        href={clientes.next_page_url}
                                        preserveState
                                    >
                                        Próxima
                                    </Link>
                                )}
                            </Button>
                        </div>
                    </nav>
                )}
            </div>
        </>
    );
}

Clientes.layout = {
    breadcrumbs: [{ title: 'Clientes', href: ClienteController.index() }],
};
