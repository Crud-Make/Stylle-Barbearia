import {
    BookOpen,
    ChartColumn,
    CalendarDays,
    CupSoda,
    LayoutGrid,
    Scissors,
    ShoppingBag,
    UserCog,
    Users,
    Wallet,
} from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import CardapioController from '@/actions/App/Http/Controllers/Cardapio/CardapioController';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import ExpositorController from '@/actions/App/Http/Controllers/Expositor/ExpositorController';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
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
