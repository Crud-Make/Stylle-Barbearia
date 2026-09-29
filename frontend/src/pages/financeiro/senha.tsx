import { Form, Head, usePage } from '@inertiajs/react';
import SenhaDoFinanceiroController from '@/actions/App/Http/Controllers/Financeiro/SenhaDoFinanceiroController';
import CamposDaSenha from '@/components/financeiro/campos-da-senha';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import {
    entrarNoFinanceiroSchema,
    senhaNovaDoFinanceiroSchema,
} from '@/schemas/financeiro/senha';

/**
 * A senha do Financeiro em página inteira, para quem abre o Financeiro por link direto ou atualiza
 * a página (pelo menu, a senha vem num modal). Sem senha criada, cria a primeira.
 */
export default function SenhaDoFinanceiro() {
    const temSenha = usePage().props.financeiroTemSenha;
    const validacao = useSchemaValidation(
        temSenha ? entrarNoFinanceiroSchema : senhaNovaDoFinanceiroSchema,
    );

    return (
        <>
            <Head title="🔒 Financeiro" />

            <div className="mx-auto flex w-full max-w-sm flex-col gap-6 p-4 md:p-6">
                <Heading
                    title="🔒 Financeiro"
                    description={
                        temSenha
                            ? 'Digite a senha do Financeiro para entrar.'
                            : 'Crie a senha do Financeiro. Ela vai ser pedida toda vez que alguém entrar aqui.'
                    }
                />
                <Form
                    {...SenhaDoFinanceiroController.store.form()}
                    {...validacao}
                    noValidate
                    resetOnError
                    className="flex flex-col gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <CamposDaSenha
                                id="senha-do-financeiro-pagina"
                                nova={!temSenha}
                                erro={errors.senha}
                            />
                            <Button className="w-full" disabled={processing}>
                                {processing && <Spinner />}
                                {temSenha ? 'Entrar' : 'Criar e entrar'}
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

SenhaDoFinanceiro.layout = {
    breadcrumbs: [
        {
            title: 'Financeiro',
            href: SenhaDoFinanceiroController.create(),
        },
    ],
};
