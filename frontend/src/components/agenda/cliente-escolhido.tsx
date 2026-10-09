import { Pencil, X } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteParaMarcarData } from '@/types';

/** Cliente já escolhido no formulário, com os botões de corrigir o cadastro e de trocar. */
export default function ClienteEscolhido({
    cliente,
    aoTrocar,
    aoEditar,
}: {
    cliente: ClienteParaMarcarData;
    aoTrocar: () => void;
    aoEditar: (() => void) | null;
}) {
    return (
        <div className="bg-muted/50 flex items-center justify-between rounded-md border px-3 py-2 text-sm">
            <span>
                <span className="font-medium">{cliente.nome}</span>
                {cliente.telefone && (
                    <span className="text-muted-foreground">
                        {' '}
                        · {formatarTelefone(cliente.telefone)}
                    </span>
                )}
            </span>
            <span className="flex shrink-0">
                {aoEditar && (
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        className="size-7"
                        aria-label="Editar cliente"
                        title="Editar cliente"
                        onClick={aoEditar}
                    >
                        <Pencil />
                    </Button>
                )}
                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    className="size-7"
                    aria-label="Trocar cliente"
                    title="Trocar cliente"
                    onClick={aoTrocar}
                >
                    <X />
                </Button>
            </span>
        </div>
    );
}
