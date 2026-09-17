import { CupSoda } from 'lucide-react';
import { emojiDaBebida } from '@/lib/emojis';
import type { EstoqueBaixoData } from '@/types';

/** Aviso pequeno do painel: bebidas do expositor no mínimo ou abaixo ("Uva: 1 de 3"). */
export default function EstoqueDoExpositor({
    bebidas,
}: {
    bebidas: EstoqueBaixoData[];
}) {
    return (
        <div className="bg-card flex flex-col gap-2 rounded-xl border p-6 shadow-sm">
            <span className="text-muted-foreground flex items-center gap-2 text-sm">
                <CupSoda className="size-4" />
                Expositor
            </span>
            {bebidas.length === 0 ? (
                <span className="font-medium">Tudo abastecido</span>
            ) : (
                <ul className="flex flex-wrap gap-x-4 gap-y-1">
                    {bebidas.map((bebida) => (
                        <li
                            key={bebida.nome}
                            className="text-destructive font-medium tabular-nums"
                        >
                            {emojiDaBebida(bebida.nome)} {bebida.nome}:{' '}
                            {bebida.estoque} de {bebida.estoqueMinimo}
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
