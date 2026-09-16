import { Form } from '@inertiajs/react';
import TwoFactorRecoveryCodes from '@/components/two-factor-recovery-codes';
import { Button } from '@/components/ui/button';
import { disable } from '@/routes/two-factor';

type Props = {
    recoveryCodesList: string[];
    fetchRecoveryCodes: () => Promise<void>;
    errors: string[];
};

/** 2FA ativado: botão de desativar e os códigos de recuperação. */
export default function TwoFactorEnabled({
    recoveryCodesList,
    fetchRecoveryCodes,
    errors,
}: Props) {
    return (
        <div className="flex flex-col items-start justify-start space-y-4">
            <p className="text-muted-foreground text-sm">
                Ao entrar, você vai precisar digitar um código aleatório gerado
                pelo aplicativo autenticador (TOTP) do seu celular.
            </p>

            <div className="relative inline">
                <Form {...disable.form()}>
                    {({ processing }) => (
                        <Button
                            variant="destructive"
                            type="submit"
                            disabled={processing}
                        >
                            Desativar
                        </Button>
                    )}
                </Form>
            </div>

            <TwoFactorRecoveryCodes
                recoveryCodesList={recoveryCodesList}
                fetchRecoveryCodes={fetchRecoveryCodes}
                errors={errors}
            />
        </div>
    );
}
