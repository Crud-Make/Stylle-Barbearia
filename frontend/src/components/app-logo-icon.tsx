import type { ImgHTMLAttributes } from 'react';

import { cn } from '@/lib/utils';

/**
 * Monograma do brasão: L + leão coroado + S.
 * A arte é preta com fundo transparente, então o tema escuro a inverte para branco.
 */
export default function AppLogoIcon({
    className,
    ...props
}: ImgHTMLAttributes<HTMLImageElement>) {
    return (
        <img
            {...props}
            src="/logo-stallys-icon.png"
            alt="Stally's Barbearia"
            className={cn('object-contain dark:invert', className)}
        />
    );
}
