import { Head } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import Paginacao from '@/components/cadastros/paginacao';
import AbasDeClientes from '@/components/clientes/abas-de-clientes';
import BuscaDeClientes from '@/components/clientes/busca-de-clientes';
import CabecalhoDeClientes from '@/components/clientes/cabecalho-de-clientes';
import ClientesDoPlano from '@/components/clientes/clientes-do-plano';
import ListaDeClientes from '@/components/clientes/lista-de-clientes';
import type {
    AssinaturaAtivaData,
    ClienteData,
    OpcoesDoPlanoData,
    Paginacao as PaginaDoLaravel,
} from '@/types';

/** Clientes: todos, com busca, e a aba Do plano (quem tem combo ou plano ativo) para dono e atendentes. */
export default function Clientes({
    clientes,
    busca,
    podeGerenciar,
    verPlanos,
    aba,
    planos,
    opcoesDoPlano,
}: {
    clientes: PaginaDoLaravel<ClienteData>;
    busca: string;
    podeGerenciar: boolean;
    verPlanos: boolean;
    aba: string;
    planos: AssinaturaAtivaData[] | null;
    opcoesDoPlano: OpcoesDoPlanoData | null;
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

                {verPlanos && <AbasDeClientes aba={aba} />}

                {planos !== null ? (
                    <ClientesDoPlano planos={planos} opcoes={opcoesDoPlano} />
                ) : (
                    <>
                        <BuscaDeClientes busca={busca} />

                        <ListaDeClientes
                            clientes={clientes.data}
                            busca={busca}
                            podeGerenciar={podeGerenciar}
                        />

                        <Paginacao pagina={clientes} />
                    </>
                )}
            </div>
        </>
    );
}

Clientes.layout = {
    breadcrumbs: [{ title: 'Clientes', href: ClienteController.index() }],
};
