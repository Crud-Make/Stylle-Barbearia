import type { ImgHTMLAttributes } from 'react';

import { useMarca } from '@/hooks/use-marca';
import { cn } from '@/lib/utils';

/** O ícone da marca desta instalação; arte escura é invertida para branco no tema escuro. */
export default function AppLogoIcon({
    className,
    ...props
}: ImgHTMLAttributes<HTMLImageElement>) {
    const marca = useMarca();

    return (
        <img
            {...props}
            src={marca.icone}
            alt={marca.nomeCompleto}
            className={cn('object-contain', marca.inverterNoEscuro, className)}
        />
    );
}
