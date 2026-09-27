import { describe, expect, it } from 'vite-plus/test';
import {
    aoClicarNoMenu,
    EVENTO_SENHA_DO_FINANCEIRO,
} from '@/lib/senha-do-financeiro';

function clique() {
    return {
        impedido: false,
        preventDefault() {
            this.impedido = true;
        },
    };
}

describe('senha do Financeiro', () => {
    it('o item que pede senha não navega e abre o modal', () => {
        const alvo = new EventTarget();
        let pedidos = 0;
        alvo.addEventListener(EVENTO_SENHA_DO_FINANCEIRO, () => pedidos++);
        const evento = clique();

        aoClicarNoMenu(true, evento, alvo);

        expect(evento.impedido).toBe(true);
        expect(pedidos).toBe(1);
    });

    it('os outros itens seguem o link normalmente', () => {
        const alvo = new EventTarget();
        let pedidos = 0;
        alvo.addEventListener(EVENTO_SENHA_DO_FINANCEIRO, () => pedidos++);
        const evento = clique();

        aoClicarNoMenu(undefined, evento, alvo);

        expect(evento.impedido).toBe(false);
        expect(pedidos).toBe(0);
    });
});
