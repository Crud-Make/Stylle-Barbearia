import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import Heading from '@/components/heading';

/** Moldura das telas de criar e editar um cadastro: título da aba, cabeçalho e o formulário. */
export default function PaginaDeFormulario({
    titulo,
    descricao,
    children,
}: {
    titulo: string;
    descricao?: string;
    children: ReactNode;
}) {
    return (
        <>
            <Head title={titulo} />

            <div className="mx-auto flex w-full max-w-xl flex-col gap-6 p-4 md:p-6 [&>header]:mb-0">
                <Heading title={titulo} description={descricao} />
                {children}
            </div>
        </>
    );
}
