import type { ReactNode } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';

/** Rótulo, controle e mensagem de erro de um campo de formulário de cadastro. */
export default function Campo({
    id,
    rotulo,
    erro,
    dica,
    children,
}: {
    id: string;
    rotulo: string;
    erro?: string;
    dica?: string;
    children: ReactNode;
}) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={id}>{rotulo}</Label>
            {children}
            {dica !== undefined && (
                <p className="text-muted-foreground text-xs">{dica}</p>
            )}
            <InputError message={erro} />
        </div>
    );
}
