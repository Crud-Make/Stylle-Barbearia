import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import LinkDeEditar from '@/components/cadastros/link-de-editar';
import { Celula, Linha } from '@/components/cadastros/tabela';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteData } from '@/types';

/** Um cliente na lista, com o telefone no formato brasileiro. */
export default function LinhaDeCliente({
    cliente,
    podeGerenciar,
}: {
    cliente: ClienteData;
    podeGerenciar: boolean;
}) {
    return (
        <Linha>
            <Celula className="font-medium">{cliente.nome}</Celula>
            <Celula className="whitespace-nowrap tabular-nums">
                {cliente.telefone === null
                    ? '—'
                    : formatarTelefone(cliente.telefone)}
            </Celula>
            <Celula className="text-muted-foreground">
                {cliente.observacao ?? ''}
            </Celula>
            {podeGerenciar && (
                <LinkDeEditar href={ClienteController.edit(cliente.id)} />
            )}
        </Linha>
    );
}
