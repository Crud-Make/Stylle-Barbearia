import { Link } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import FidelidadeDoCliente from '@/components/clientes/fidelidade-do-cliente';
import IdentidadeDoCliente from '@/components/clientes/identidade-do-cliente';
import TelefoneDoCliente from '@/components/clientes/telefone-do-cliente';
import VisitasDoCliente from '@/components/clientes/visitas-do-cliente';
import { Button } from '@/components/ui/button';
import type { ClienteData } from '@/types';

/** Colunas da lista no desktop; no celular cada cliente vira um bloco empilhado. */
export const colunasDaLista =
    'md:grid md:grid-cols-[minmax(0,2fr)_minmax(0,1.2fr)_minmax(0,1.5fr)_5.5rem] md:items-center md:gap-6';

/** Um cliente na lista: quem é, como falar com ele, quando veio e o link de editar. */
export default function ItemDeCliente({
    cliente,
    podeGerenciar,
}: {
    cliente: ClienteData;
    podeGerenciar: boolean;
}) {
    return (
        <li
            className={`flex flex-col gap-3 border-t p-4 first:border-t-0 md:px-6 ${colunasDaLista}`}
        >
            <IdentidadeDoCliente cliente={cliente} />
            <div className="pl-13 md:pl-0">
                <TelefoneDoCliente telefone={cliente.telefone} />
            </div>
            <div className="flex flex-col gap-1 pl-13 md:pl-0">
                <VisitasDoCliente cliente={cliente} />
                <FidelidadeDoCliente fidelidade={cliente.fidelidade} />
            </div>
            <div className="md:text-right">
                {podeGerenciar && (
                    <Button
                        variant="outline"
                        asChild
                        className="h-11 w-full md:h-8 md:w-auto"
                    >
                        <Link
                            href={ClienteController.edit(cliente.id)}
                            aria-label={`Editar ${cliente.nome}`}
                        >
                            <Pencil />
                            Editar
                        </Link>
                    </Button>
                )}
            </div>
        </li>
    );
}
