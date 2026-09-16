import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import type { Paginacao as PaginaDoLaravel } from '@/types';

/** Botão de ir para a página anterior ou a próxima; sem endereço, fica desabilitado. */
function BotaoDePagina({
    url,
    rotulo,
}: {
    url: string | null;
    rotulo: string;
}) {
    return (
        <Button
            variant="outline"
            size="sm"
            className="h-11 px-4 md:h-8"
            disabled={url === null}
            asChild={url !== null}
        >
            {url === null ? (
                <span>{rotulo}</span>
            ) : (
                <Link href={url} preserveState>
                    {rotulo}
                </Link>
            )}
        </Button>
    );
}

/** Navegação entre páginas de uma listagem paginada; some quando há uma página só. */
export default function Paginacao<T>({
    pagina,
}: {
    pagina: PaginaDoLaravel<T>;
}) {
    if (pagina.last_page <= 1) {
        return null;
    }

    return (
        <nav
            aria-label="Páginas"
            className="flex flex-wrap items-center justify-between gap-3 text-sm"
        >
            <span className="text-muted-foreground tabular-nums">
                {pagina.from}–{pagina.to} de {pagina.total} · página{' '}
                {pagina.current_page} de {pagina.last_page}
            </span>
            <div className="flex gap-2">
                <BotaoDePagina url={pagina.prev_page_url} rotulo="Anterior" />
                <BotaoDePagina url={pagina.next_page_url} rotulo="Próxima" />
            </div>
        </nav>
    );
}
