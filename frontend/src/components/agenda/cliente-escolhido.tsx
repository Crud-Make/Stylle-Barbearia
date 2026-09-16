import { X } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteParaMarcarData } from '@/types';

/** Cliente já escolhido no formulário, com o botão de trocar. */
export default function ClienteEscolhido({
    cliente,
    aoTrocar,
}: {
    cliente: ClienteParaMarcarData;
    aoTrocar: () => void;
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
            <Button
                type="button"
                variant="ghost"
                size="icon"
                className="size-7"
                aria-label="Trocar cliente"
                onClick={aoTrocar}
            >
                <X />
            </Button>
        </div>
    );
}
