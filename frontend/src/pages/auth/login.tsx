import { Form, Head } from '@inertiajs/react';
import CamposDeLogin from '@/components/auth/campos-de-login';
import PasskeyVerify from '@/components/passkey-verify';
import { store } from '@/routes/login';

type Props = {
    status?: string;
    canResetPassword: boolean;
};

export default function Login({ status, canResetPassword }: Props) {
    return (
        <>
            <Head title="Entrar" />

            <PasskeyVerify />

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <CamposDeLogin
                        errors={errors}
                        processing={processing}
                        canResetPassword={canResetPassword}
                    />
                )}
            </Form>

            {status && (
                <div className="mb-4 text-center text-sm font-medium text-green-600">
                    {status}
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'Entre na sua conta',
    description: 'Informe seu e-mail e sua senha para entrar',
};
