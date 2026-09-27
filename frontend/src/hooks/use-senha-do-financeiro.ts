import { router, useHttp } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useEffect, useState } from 'react';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import { EVENTO_SENHA_DO_FINANCEIRO } from '@/lib/senha-do-financeiro';
import { store as confirmarSenha } from '@/routes/password/confirm';

/**
 * Modal da senha do Financeiro: abre quando um menu pede, confere a senha do login no Fortify sem
 * sair da tela e, se estiver certa, entra no Financeiro (o servidor aceita a confirmação recém-feita
 * e libera a entrada). Senha errada: o erro aparece no próprio modal.
 */
export function useSenhaDoFinanceiro() {
    const [aberto, setAberto] = useState(false);
    const http = useHttp({ password: '' });

    useEffect(() => {
        const abrir = () => setAberto(true);
        window.addEventListener(EVENTO_SENHA_DO_FINANCEIRO, abrir);

        return () =>
            window.removeEventListener(EVENTO_SENHA_DO_FINANCEIRO, abrir);
    }, []);

    const mudarAberto = (valor: boolean): void => {
        setAberto(valor);

        if (!valor) {
            http.resetAndClearErrors();
        }
    };

    const entrar = (evento: FormEvent): void => {
        evento.preventDefault();
        void http.post(confirmarSenha.url(), {
            // Pedindo JSON, o Fortify responde 201 ou 422 com o erro da senha, sem redirecionar.
            headers: { Accept: 'application/json' },
            onSuccess: () => {
                mudarAberto(false);
                router.visit(FinanceiroController.index.url());
            },
        });
    };

    return { aberto, mudarAberto, entrar, http };
}
