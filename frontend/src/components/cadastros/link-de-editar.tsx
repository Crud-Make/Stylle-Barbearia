import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { Celula } from '@/components/cadastros/tabela';

/** Última célula de uma linha de cadastro, com o link para editar o registro. */
export default function LinkDeEditar({
    href,
}: {
    href: NonNullable<InertiaLinkProps['href']>;
}) {
    return (
        <Celula className="text-right">
            <Link
                href={href}
                className="font-medium underline-offset-4 hover:underline"
            >
                Editar
            </Link>
        </Celula>
    );
}
