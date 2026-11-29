/**
 * Lista de atualizações do sistema. A cada entrega, acrescente UMA linha no topo
 * com um id novo (data + sufixo); quem entrar vê a notificação uma vez só.
 */
export const novidades: { id: string; texto: string }[] = [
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
