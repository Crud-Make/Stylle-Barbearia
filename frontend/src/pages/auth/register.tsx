import { Form, Head } from '@inertiajs/react';
import CamposDeCadastro from '@/components/auth/campos-de-cadastro';
import { store } from '@/routes/register';

type Props = {
    passwordRules: string;
};

export default function Register({ passwordRules }: Props) {
    return (
        <>
            <Head title="Criar conta" />
            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <CamposDeCadastro
                        errors={errors}
                        processing={processing}
                        passwordRules={passwordRules}
                    />
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Criar conta',
    description: 'Preencha seus dados para criar sua conta',
};
