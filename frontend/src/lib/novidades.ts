/**
 * Lista de atualizações do sistema. A cada entrega, acrescente UMA linha no topo
 * com um id novo (data + sufixo); quem entrar vê a notificação uma vez só.
 */
export const novidades: { id: string; texto: string }[] = [
    {
        id: '2026-11-29-whatsapp-app-do-pc',
        texto: 'Agenda: o ícone do WhatsApp abre direto o aplicativo do PC, com a mensagem pronta para enviar',
    },
    {
        id: '2026-11-29-whatsapp-agenda',
        texto: 'Agenda: ícone do WhatsApp no horário abre a confirmação pronta para o cliente',
    },
    {
        id: '2026-11-29-bebidas-painel',
        texto: 'Painel: Bebidas no lugar da Caixinha, com o copo enchendo no dia',
    },
    {
        id: '2026-11-29-criar-apagar-plano',
        texto: 'Planos: criar plano novo e lixeira no Editar plano',
    },
    {
        id: '2026-11-29-bebidas-caixa',
        texto: 'Caixa: bebidas à parte dos produtos e contagem no fechamento',
    },
    {
        id: '2026-11-29-vendas-barbeiro',
        texto: 'Barbeiros: produtos vendidos no mês com cada venda e o cliente',
    },
    {
        id: '2026-11-29-ranking-produtos',
        texto: 'Ranking: novo pódio de quem mais vendeu produto',
    },
    {
        id: '2026-11-29-marca',
        texto: 'Nome e marca da barbearia configuráveis',
    },
];

const CHAVE = 'novidades-vistas';

/** Devolve as novidades que este navegador ainda não viu e marca todas como vistas. */
export function novidadesNaoVistas(): { id: string; texto: string }[] {
    const vistas: string[] = JSON.parse(localStorage.getItem(CHAVE) ?? '[]');
    const novas = novidades.filter((n) => !vistas.includes(n.id));
    localStorage.setItem(CHAVE, JSON.stringify(novidades.map((n) => n.id)));

    return novas;
}
