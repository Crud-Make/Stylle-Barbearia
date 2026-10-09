import { Link, usePage } from '@inertiajs/react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import AcertoController from '@/actions/App/Http/Controllers/Barbeiros/AcertoController';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import RankingController from '@/actions/App/Http/Controllers/Barbeiros/RankingController';
import { cn } from '@/lib/utils';

const abas = [
    {
        rotulo: '🏆 Ranking',
        href: RankingController.index(),
        ativa: (tela: string) => tela === 'barbeiros/ranking',
    },
    {
        rotulo: '💈 Barbeiros',
        href: BarbeiroController.index(),
        ativa: (tela: string) =>
            tela === 'barbeiros/index' || tela === 'barbeiros/show',
    },
    {
        rotulo: '💰 Financeiro',
        href: AcertoController.index(),
        ativa: (tela: string) => tela === 'barbeiros/financeiro',
    },
    {
        rotulo: '📅 Agenda',
        href: AgendaController.index(),
        ativa: (tela: string) => tela.startsWith('agenda/'),
        soNoApp: true,
    },
];

/**
 * Abas dos Barbeiros, no sistema e no app do barbeiro: Ranking, Barbeiros e Financeiro. No app entra
 * também a Agenda (no sistema ela fica no menu).
 */
export default function AbasDoApp() {
    const { component: tela, props } = usePage();
    const visiveis = abas.filter(
        (aba) => !('soNoApp' in aba) || props.areaDoBarbeiro,
    );

    return (
        <nav className="mx-auto grid w-full max-w-4xl auto-cols-fr grid-flow-col gap-1 px-4 pb-2 md:px-6">
            {visiveis.map((aba) => (
                <Link
                    key={aba.rotulo}
                    href={aba.href}
                    className={cn(
                        'rounded-md px-2 py-2 text-center text-sm font-medium transition-colors',
                        aba.ativa(tela)
                            ? 'bg-foreground text-background'
                            : 'text-muted-foreground hover:bg-muted',
                    )}
                >
                    {aba.rotulo}
                </Link>
            ))}
        </nav>
    );
}
