import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

/** Salvar e Cancelar ao pé de um formulário de cadastro. */
export default function BotoesDoFormulario({
    enviando,
    voltarPara,
}: {
    enviando: boolean;
    voltarPara: NonNullable<InertiaLinkProps['href']>;
}) {
    return (
        <div className="flex items-center gap-3">
            <Button disabled={enviando}>Salvar</Button>
            <Button variant="ghost" asChild>
                <Link href={voltarPara}>Cancelar</Link>
            </Button>
        </div>
    );
}
