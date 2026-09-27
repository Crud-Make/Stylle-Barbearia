/** Evento que abre o modal da senha do Financeiro: os menus disparam, o layout escuta. */
export const EVENTO_SENHA_DO_FINANCEIRO = 'stallys:senha-do-financeiro';

/** Abre o modal da senha (em vez de navegar direto para o Financeiro). */
export function pedirSenhaDoFinanceiro(alvo: EventTarget = window): void {
    alvo.dispatchEvent(new Event(EVENTO_SENHA_DO_FINANCEIRO));
}

/**
 * Clique num item do menu: se o item pede senha, não navega e abre o modal; senão, deixa o link
 * seguir normalmente.
 */
export function aoClicarNoMenu(
    pedeSenha: boolean | undefined,
    evento: { preventDefault(): void },
    alvo?: EventTarget,
): void {
    if (pedeSenha !== true) {
        return;
    }

    evento.preventDefault();
    pedirSenhaDoFinanceiro(alvo);
}
