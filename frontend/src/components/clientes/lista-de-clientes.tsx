import { Link } from '@inertiajs/react';
import { Users } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import ItemDeCliente, {
    colunasDaLista,
} from '@/components/clientes/item-de-cliente';
import { Button } from '@/components/ui/button';
import type { ClienteData } from '@/types';

function ListaVazia({ busca }: { busca: string }) {
    return (
        <div className="flex flex-col items-center gap-3 px-4 py-12 text-center">
            <div className="bg-muted flex size-10 items-center justify-center rounded-full">
                <Users className="text-muted-foreground size-5" />
            </div>
            <p className="text-muted-foreground text-sm">
                {busca === ''
                    ? 'Nenhum cliente cadastrado ainda.'
                    : `Nenhum cliente encontrado para “${busca}”.`}
            </p>
            {busca !== '' && (
                <Button variant="outline" asChild className="h-11 md:h-9">
                    <Link href={ClienteController.index()}>Limpar busca</Link>
                </Button>
            )}
        </div>
    );
}

/** Os clientes da página atual num cartão, com cabeçalho de colunas no desktop. */
export default function ListaDeClientes({
    clientes,
    busca,
    podeGerenciar,
}: {
    clientes: ClienteData[];
    busca: string;
    podeGerenciar: boolean;
}) {
    return (
        <div className="bg-card overflow-hidden rounded-xl border shadow-sm">
            {clientes.length === 0 ? (
                <ListaVazia busca={busca} />
            ) : (
                <>
                    <div
                        aria-hidden
                        className={`bg-muted/50 text-muted-foreground hidden border-b px-6 py-3 text-sm font-medium ${colunasDaLista}`}
                    >
                        <span>Cliente</span>
                        <span>Contato</span>
                        <span>Visitas</span>
                        <span />
                    </div>
                    <ul>
                        {clientes.map((cliente) => (
                            <ItemDeCliente
                                key={cliente.id}
                                cliente={cliente}
                                podeGerenciar={podeGerenciar}
                            />
                        ))}
                    </ul>
                </>
            )}
        </div>
    );
}
