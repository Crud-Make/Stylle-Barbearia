import { Form, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import SenhaDoFinanceiroController from '@/actions/App/Http/Controllers/Financeiro/SenhaDoFinanceiroController';
import CamposDaSenha from '@/components/financeiro/campos-da-senha';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { EVENTO_SENHA_DO_FINANCEIRO } from '@/lib/senha-do-financeiro';
import {
    entrarNoFinanceiroSchema,
    senhaNovaDoFinanceiroSchema,
} from '@/schemas/financeiro/senha';

/**
 * O modal da senha própria do Financeiro, montado uma vez no layout; os menus abrem ao tocar em
 * Financeiro. Senha certa: o servidor libera e leva ao Financeiro. Enquanto a senha não existe,
 * o modal cria a primeira.
 */
export default function SenhaDoFinanceiro() {
    const [aberto, setAberto] = useState(false);
    const temSenha = usePage().props.financeiroTemSenha;
    const validacaoEntrar = useSchemaValidation(entrarNoFinanceiroSchema);
    const validacaoCriar = useSchemaValidation(senhaNovaDoFinanceiroSchema);

    useEffect(() => {
        const abrir = () => setAberto(true);
        window.addEventListener(EVENTO_SENHA_DO_FINANCEIRO, abrir);

        return () =>
            window.removeEventListener(EVENTO_SENHA_DO_FINANCEIRO, abrir);
    }, []);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogContent className="sm:max-w-sm">
                {aberto && (
                    <Form
                        {...SenhaDoFinanceiroController.store.form()}
                        {...(temSenha ? validacaoEntrar : validacaoCriar)}
                        noValidate
                        resetOnError
                        onSuccess={() => setAberto(false)}
                        className="flex flex-col gap-4"
                    >
                        {({ processing, errors }) => (
                            <>
                                <DialogHeader>
                                    <DialogTitle>🔒 Financeiro</DialogTitle>
                                    <DialogDescription>
                                        {temSenha
                                            ? 'Digite a senha do Financeiro para entrar.'
                                            : 'Crie a senha do Financeiro. Ela vai ser pedida toda vez que alguém entrar aqui.'}
                                    </DialogDescription>
                                </DialogHeader>
                                <CamposDaSenha
                                    id="senha-do-financeiro"
                                    nova={!temSenha}
                                    erro={errors.senha}
                                />
                                <DialogFooter>
                                    <Button
                                        type="submit"
                                        className="w-full"
                                        disabled={processing}
                                    >
                                        {processing && <Spinner />}
                                        {temSenha ? 'Entrar' : 'Criar e entrar'}
                                    </Button>
                                </DialogFooter>
                            </>
                        )}
                    </Form>
                )}
            </DialogContent>
        </Dialog>
    );
}
