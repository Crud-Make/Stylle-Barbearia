import { Link } from '@inertiajs/react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import { cn } from '@/lib/utils';

const abas = [
    { valor: 'todos', rotulo: '👥 Todos', query: {} },
    { valor: 'plano', rotulo: '⭐ Do plano', query: { aba: 'plano' } },
] as const;

/** Abas da tela Clientes: todos os clientes ou só quem tem combo ou plano ativo. */
export default function AbasDeClientes({ aba }: { aba: string }) {
    return (
        <nav
            aria-label="Abas de clientes"
            className="bg-muted flex w-fit gap-1 rounded-lg p-1"
        >
            {abas.map((item) => (
                <Link
                    key={item.valor}
                    href={ClienteController.index({ query: item.query })}
                    aria-current={aba === item.valor ? 'page' : undefined}
                    className={cn(
                        'rounded-md px-4 py-2 text-sm font-medium transition-colors',
                        aba === item.valor
                            ? 'bg-background shadow-sm'
                            : 'text-muted-foreground hover:text-foreground',
                    )}
                >
                    {item.rotulo}
                </Link>
            ))}
        </nav>
    );
}
