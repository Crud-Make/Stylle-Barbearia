import { Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import { Button } from '@/components/ui/button';

function resumo(total: number, busca: string): string {
    if (busca !== '') {
        return total === 1
            ? '1 cliente encontrado'
            : `${total.toLocaleString('pt-BR')} clientes encontrados`;
    }

    return total === 1
        ? '1 cliente cadastrado'
        : `${total.toLocaleString('pt-BR')} clientes cadastrados`;
}

/** Título da tela, quantos clientes há (ou foram achados na busca) e o botão de cadastrar. */
export default function CabecalhoDeClientes({
    total,
    busca,
    podeGerenciar,
}: {
    total: number;
    busca: string;
    podeGerenciar: boolean;
}) {
    return (
        <div className="flex flex-wrap items-end justify-between gap-4">
            <div className="flex flex-col gap-0.5">
                <h2 className="text-xl font-semibold tracking-tight">
                    👥 Clientes
                </h2>
                <p className="text-muted-foreground text-sm tabular-nums">
                    {resumo(total, busca)}
                </p>
            </div>
            {podeGerenciar && (
                <Button asChild className="h-11 px-4 md:h-9">
                    <Link href={ClienteController.create()}>
                        <Plus />
                        Novo cliente
                    </Link>
                </Button>
            )}
        </div>
    );
}
