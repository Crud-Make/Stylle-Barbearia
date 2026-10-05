import { Link } from '@inertiajs/react';
import MeuPainelController from '@/actions/App/Http/Controllers/MeuPainel/MeuPainelController';
import { nomesDaJanela } from '@/lib/meu-painel';
import { cn } from '@/lib/utils';
import type { JanelaDoPainel } from '@/types';

const janelas: JanelaDoPainel[] = ['dia', 'semana', 'mes'];

/** Dia, Semana ou Mês, mantendo o dia escolhido. */
export default function SeletorDeJanela({
    janela,
    data,
}: {
    janela: JanelaDoPainel;
    data: string;
}) {
    return (
        <nav
            aria-label="Período"
            className="bg-muted inline-flex h-9 items-center rounded-md p-0.5"
        >
            {janelas.map((opcao) => (
                <Link
                    key={opcao}
                    href={MeuPainelController.index({
                        query: { janela: opcao, data },
                    })}
                    preserveScroll
                    aria-current={opcao === janela ? 'page' : undefined}
                    className={cn(
                        'rounded px-3 py-1.5 text-sm font-medium transition-colors',
                        opcao === janela
                            ? 'bg-background text-foreground shadow-sm'
                            : 'text-muted-foreground hover:text-foreground',
                    )}
                >
                    {nomesDaJanela[opcao]}
                </Link>
            ))}
        </nav>
    );
}
