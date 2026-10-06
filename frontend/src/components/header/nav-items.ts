import {
    BookOpen,
    ChartColumn,
    CalendarDays,
    CupSoda,
    HandCoins,
    Landmark,
    LayoutGrid,
    Smartphone,
    Scissors,
    ShoppingBag,
    Trophy,
    UserCog,
    Users,
    Wallet,
} from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import RankingController from '@/actions/App/Http/Controllers/Barbeiros/RankingController';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import CardapioController from '@/actions/App/Http/Controllers/Cardapio/CardapioController';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import ExpositorController from '@/actions/App/Http/Controllers/Expositor/ExpositorController';
import FiadoController from '@/actions/App/Http/Controllers/Fiado/FiadoController';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import MeuPainelController from '@/actions/App/Http/Controllers/MeuPainel/MeuPainelController';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

/** Itens do menu principal: a mesma lista serve o menu lateral e o cabeçalho. */
export const mainNavItems: NavItem[] = [
    {
        title: 'Painel',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Meu painel',
        href: MeuPainelController.index(),
        icon: Smartphone,
    },
    {
        title: 'Agenda',
        href: AgendaController.index(),
        icon: CalendarDays,
    },
    {
        title: 'Cardápio',
        href: CardapioController.index(),
        icon: BookOpen,
    },
    {
        title: 'Caixa',
        href: CaixaController.index(),
        icon: Wallet,
    },
    {
        title: 'Inadimplentes',
        href: FiadoController.index(),
        icon: HandCoins,
    },
    {
        title: 'Financeiro',
        href: FinanceiroController.index(),
        icon: Landmark,
        pedeSenha: true,
    },
    {
        title: 'Expositor',
        href: ExpositorController.index(),
        icon: CupSoda,
    },
    {
        title: 'Loja',
        href: LojaController.index(),
        icon: ShoppingBag,
    },
    {
        title: 'Barbeiros',
        href: BarbeiroController.index(),
        icon: ChartColumn,
    },
    {
        title: 'Ranking',
        href: RankingController.index(),
        icon: Trophy,
    },
    {
        title: 'Clientes',
        href: ClienteController.index(),
        icon: Users,
    },
    {
        title: 'Serviços',
        href: ServicoController.index(),
        icon: Scissors,
    },
    {
        title: 'Equipe',
        href: ProfissionalController.index(),
        icon: UserCog,
    },
];

/**
 * O menu de quem está logado: o Financeiro só para quem pode vê-lo (o dono), o Fiado para o dono e
 * as atendentes, o Meu painel para quem atende, e o contador de pedidos de acesso na Equipe. No app
 * do barbeiro (endereço separado), o menu é só o Meu painel.
 */
export function itensDoMenu({
    pedidosDeAcesso,
    verFinanceiro,
    verFiado,
    verMeuPainel,
    areaDoBarbeiro,
}: {
    pedidosDeAcesso: number;
    verFinanceiro: boolean;
    verFiado: boolean;
    verMeuPainel: boolean;
    areaDoBarbeiro: boolean;
}): NavItem[] {
    const meuPainel = MeuPainelController.index().url;

    if (areaDoBarbeiro) {
        return mainNavItems.filter(
            (item) =>
                typeof item.href !== 'string' && item.href.url === meuPainel,
        );
    }

    const escondidos = [
        ...(verFinanceiro ? [] : [FinanceiroController.index().url]),
        ...(verFiado ? [] : [FiadoController.index().url]),
        ...(verMeuPainel ? [] : [meuPainel]),
    ];
    const equipe = ProfissionalController.index().url;

    return mainNavItems
        .filter(
            (item) =>
                typeof item.href === 'string' ||
                !escondidos.includes(item.href.url),
        )
        .map((item) =>
            typeof item.href !== 'string' && item.href.url === equipe
                ? { ...item, contador: pedidosDeAcesso }
                : item,
        );
}
