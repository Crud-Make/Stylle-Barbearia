import { Form } from '@inertiajs/react';
import { RefreshCw } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { regenerateRecoveryCodes } from '@/routes/two-factor';

/** Gera novos códigos de recuperação e recarrega a lista. */
export default function RegenerateCodesButton({
    onSuccess,
}: {
    onSuccess: () => Promise<void>;
}) {
    return (
        <Form
            {...regenerateRecoveryCodes.form()}
            options={{ preserveScroll: true }}
            onSuccess={onSuccess}
        >
            {({ processing }) => (
                <Button
                    variant="secondary"
                    type="submit"
                    disabled={processing}
                    aria-describedby="regenerate-warning"
                >
                    <RefreshCw /> Gerar novos códigos
                </Button>
            )}
        </Form>
    );
}
