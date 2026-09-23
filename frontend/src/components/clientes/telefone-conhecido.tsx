import { UserCheck } from 'lucide-react';
import { Button } from '@/components/ui/button';

/**
 * Aviso de que o WhatsApp digitado no cliente novo já é de um cliente cadastrado, com o botão
 * para usar esse cliente em vez de cadastrar outro. É o telefone que diferencia dois "João".
 */
export default function TelefoneConhecido({
    cliente,
    aoUsar,
}: {
    cliente: { nome: string };
    aoUsar: () => void;
}) {
    return (
        <div
            role="status"
            className="flex flex-wrap items-center justify-between gap-2 rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200"
        >
            <span>
                Esse número já é de <strong>{cliente.nome}</strong>.
            </span>
            <Button type="button" size="sm" variant="outline" onClick={aoUsar}>
                <UserCheck />
                Usar {cliente.nome}
            </Button>
        </div>
    );
}
