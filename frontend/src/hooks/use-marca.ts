import { usePage } from '@inertiajs/react';

/**
 * A marca da barbearia desta instalação (MARCA no .env do backend): nome, logo e ícone.
 *
 * `inverterNoEscuro` vale para arte escura sobre transparente (Stally's): o tema escuro e as
 * faixas pretas a deixam branca. Arte clara (o dourado da Instinto) fica como está.
 */
export function useMarca() {
    const { marca } = usePage().props;
    const pasta = `/marcas/${marca.slug}`;

    return {
        ...marca,
        logo: `${pasta}/logo.png`,
        icone: `${pasta}/icone.png`,
        inverterNoEscuro: marca.logoEscura ? 'dark:invert' : '',
        inverterNoPreto: marca.logoEscura ? 'invert' : '',
    };
}
