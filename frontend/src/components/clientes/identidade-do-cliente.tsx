import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { useInitials } from '@/hooks/use-initials';
import type { ClienteData } from '@/types';

/** Avatar de iniciais, nome em destaque e, embaixo, o aniversário, a cidade e a observação curta. */
export default function IdentidadeDoCliente({
    cliente,
}: {
    cliente: ClienteData;
}) {
    const iniciais = useInitials();

    return (
        <div className="flex min-w-0 items-center gap-3">
            <Avatar className="size-10">
                <AvatarFallback className="text-sm font-semibold">
                    {iniciais(cliente.nome)}
                </AvatarFallback>
            </Avatar>
            <div className="flex min-w-0 flex-col">
                <span className="truncate font-medium">{cliente.nome}</span>
                {(cliente.aniversario !== null || cliente.cidade !== null) && (
                    <span className="text-muted-foreground text-sm">
                        {[
                            cliente.aniversario && `🎂 ${cliente.aniversario}`,
                            cliente.cidade && `📍 ${cliente.cidade}`,
                        ]
                            .filter(Boolean)
                            .join(' · ')}
                    </span>
                )}
                {cliente.observacao !== null && (
                    <span
                        className="text-muted-foreground truncate text-sm"
                        title={cliente.observacao}
                    >
                        {cliente.observacao}
                    </span>
                )}
            </div>
        </div>
    );
}
