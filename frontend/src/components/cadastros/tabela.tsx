import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

/** Tabela simples das telas de cadastro, com rolagem horizontal no celular. */
export function Tabela({ children }: { children: ReactNode }) {
    return (
        <div className="overflow-x-auto rounded-xl border">
            <table className="w-full text-left text-sm">{children}</table>
        </div>
    );
}

export function Cabecalho({ colunas }: { colunas: string[] }) {
    return (
        <thead className="bg-muted/50 text-muted-foreground">
            <tr>
                {colunas.map((coluna, i) => (
                    <th key={i} className="px-4 py-3 font-medium">
                        {coluna}
                    </th>
                ))}
            </tr>
        </thead>
    );
}

export function Linha({
    inativa = false,
    children,
}: {
    inativa?: boolean;
    children: ReactNode;
}) {
    return (
        <tr className={cn('border-t', inativa && 'text-muted-foreground')}>
            {children}
        </tr>
    );
}

export function Celula({
    className,
    children,
}: {
    className?: string;
    children: ReactNode;
}) {
    return <td className={cn('px-4 py-3', className)}>{children}</td>;
}

export function Vazia({ colunas, texto }: { colunas: number; texto: string }) {
    return (
        <tr className="border-t">
            <td
                colSpan={colunas}
                className="text-muted-foreground px-4 py-8 text-center"
            >
                {texto}
            </td>
        </tr>
    );
}
