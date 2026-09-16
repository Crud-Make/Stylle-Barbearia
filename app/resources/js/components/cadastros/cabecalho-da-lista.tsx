import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';

/** Título de uma tela de cadastro, com o botão de novo registro para quem pode cadastrar. */
export default function CabecalhoDaLista({
    titulo,
    descricao,
    novo,
}: {
    titulo: string;
    descricao: string;
    novo: {
        rotulo: string;
        href: NonNullable<InertiaLinkProps['href']>;
    } | null;
}) {
    return (
        <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
            <Heading title={titulo} description={descricao} />
            {novo !== null && (
                <Button asChild>
                    <Link href={novo.href}>
                        <Plus />
                        {novo.rotulo}
                    </Link>
                </Button>
            )}
        </div>
    );
}
