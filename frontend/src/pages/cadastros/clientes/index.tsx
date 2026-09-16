import { Head } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import Paginacao from '@/components/cadastros/paginacao';
import BuscaDeClientes from '@/components/clientes/busca-de-clientes';
import CabecalhoDeClientes from '@/components/clientes/cabecalho-de-clientes';
import ListaDeClientes from '@/components/clientes/lista-de-clientes';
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
    return (
        <>
            <Head title="Clientes" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-4 p-4 md:gap-6 md:p-6">
                <CabecalhoDeClientes
                    total={clientes.total}
                    busca={busca}
                    podeGerenciar={podeGerenciar}
                />

                <BuscaDeClientes busca={busca} />

                <ListaDeClientes
                    clientes={clientes.data}
                    busca={busca}
                    podeGerenciar={podeGerenciar}
                />

                <Paginacao pagina={clientes} />
            </div>
        </>
    );
}

Clientes.layout = {
    breadcrumbs: [{ title: 'Clientes', href: ClienteController.index() }],
};
