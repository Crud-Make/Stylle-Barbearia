import { UserRound, X } from 'lucide-react';
import { Button } from '@/components/ui/button';
import type { OpcaoDeClienteData } from '@/types';

/** O cliente escolhido na busca ou só o nome digitado de quem ainda não tem cadastro. */
export type Escolha = { cliente: OpcaoDeClienteData } | { novo: string };

/** O cliente da escolha à vista, com o X para voltar à busca. */
export function ClienteMarcado({
    escolha,
    aoTrocar,
}: {
    escolha: Escolha;
    aoTrocar: () => void;
}) {
    return (
        <div className="bg-muted/50 flex h-11 items-center gap-2 rounded-md border px-3">
            <UserRound className="text-muted-foreground size-4" />
            <span className="flex-1 truncate font-medium">
                {'cliente' in escolha ? escolha.cliente.nome : escolha.novo}
                {'novo' in escolha && (
                    <span className="text-muted-foreground font-normal">
                        {' '}
                        · cliente novo
                    </span>
                )}
            </span>
            <Button
                type="button"
                variant="ghost"
                size="icon"
                onClick={aoTrocar}
                aria-label="Trocar cliente"
            >
                <X />
            </Button>
        </div>
    );
}

/** O que vai para o servidor: o id do cliente escolhido ou o nome de quem ainda não tem cadastro. */
export function CamposDaEscolha({ escolha }: { escolha: Escolha | null }) {
    return (
        <>
            <input
                type="hidden"
                name="cliente_id"
                value={
                    escolha !== null && 'cliente' in escolha
                        ? escolha.cliente.id
                        : ''
                }
            />
            <input
                type="hidden"
                name="cliente_novo"
                value={
                    escolha !== null && 'novo' in escolha ? escolha.novo : ''
                }
            />
        </>
    );
}
