import { Form } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { enable } from '@/routes/two-factor';

type Props = {
    hasSetupData: boolean;
    onOpenSetup: () => void;
};

/** 2FA desativado: ativa, ou retoma a configuração já começada. */
export default function TwoFactorDisabled({
    hasSetupData,
    onOpenSetup,
}: Props) {
    return (
        <div className="flex flex-col items-start justify-start space-y-4">
            <p className="text-muted-foreground text-sm">
                Com a autenticação em duas etapas ativada, você vai precisar
                digitar um código ao entrar. O código é gerado por um aplicativo
                autenticador (TOTP) no seu celular.
            </p>

            <div>
                {hasSetupData ? (
                    <Button onClick={onOpenSetup}>
                        <ShieldCheck />
                        Continuar configuração
                    </Button>
                ) : (
                    <Form {...enable.form()} onSuccess={onOpenSetup}>
                        {({ processing }) => (
                            <Button type="submit" disabled={processing}>
                                Ativar
                            </Button>
                        )}
                    </Form>
                )}
            </div>
        </div>
    );
}
