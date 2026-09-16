import { Head } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import BuscaDeClientes from '@/components/cadastros/busca-de-clientes';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import LinhaDeCliente from '@/components/cadastros/linha-de-cliente';
import Paginacao from '@/components/cadastros/paginacao';
import { Cabecalho, Tabela, Vazia } from '@/components/cadastros/tabela';
import type { ClienteData, Paginacao as PaginaDoLaravel } from '@/types';

export default function Clientes({
    clientes,
    busca,
    podeGerenciar,
}: {
    clientes: PaginaDoLaravel<ClienteData>;
    busca: string;
    podeGerenciar: boolean;
}) {
    const colunas = [
        'Nome',
        'Telefone',
        'Observação',
        ...(podeGerenciar ? [''] : []),
    ];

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

                <BuscaDeClientes busca={busca} />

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
                            <LinhaDeCliente
                                key={cliente.id}
                                cliente={cliente}
                                podeGerenciar={podeGerenciar}
                            />
                        ))}
                    </tbody>
                </Tabela>

                <Paginacao pagina={clientes} />
            </div>
        </>
    );
}

Clientes.layout = {
    breadcrumbs: [{ title: 'Clientes', href: ClienteController.index() }],
};
