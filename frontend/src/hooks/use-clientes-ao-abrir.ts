import { router } from '@inertiajs/react';
import { useFetchWhenOpen } from '@/hooks/use-fetch-when-open';

/** Carrega a prop opcional `clientes` da agenda na primeira vez que o formulário abre. */
export function useClientesAoAbrir(aberto: boolean, carregados: boolean): void {
    useFetchWhenOpen(
        aberto,
        carregados,
        () =>
            new Promise<void>((resolve) => {
                router.reload({
                    only: ['clientes'],
                    onFinish: () => resolve(),
                });
            }),
    );
}
