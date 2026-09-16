import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import type { Props as ManagePasskeysProps } from '@/components/manage-passkeys';
import ManagePasskeys from '@/components/manage-passkeys';
import type { Props as ManageTwoFactorProps } from '@/components/manage-two-factor';
import ManageTwoFactor from '@/components/manage-two-factor';
import FormularioDeSenha from '@/components/settings/formulario-de-senha';
import { edit } from '@/routes/security';

// oxfmt-ignore
type Props = {
    passwordRules: string;
} & ManagePasskeysProps &
    ManageTwoFactorProps;

export default function Security(props: Props) {
    return (
        <>
            <Head title="Configurações de segurança" />

            <h1 className="sr-only">Configurações de segurança</h1>

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Atualizar senha"
                    description="Use uma senha longa e aleatória para manter sua conta segura"
                />

                <FormularioDeSenha passwordRules={props.passwordRules} />
            </div>

            <ManageTwoFactor
                canManageTwoFactor={props.canManageTwoFactor}
                requiresConfirmation={props.requiresConfirmation}
                twoFactorEnabled={props.twoFactorEnabled}
            />

            <ManagePasskeys
                canManagePasskeys={props.canManagePasskeys}
                passkeys={props.passkeys}
            />
        </>
    );
}

Security.layout = {
    breadcrumbs: [
        {
            title: 'Configurações de segurança',
            href: edit(),
        },
    ],
};
