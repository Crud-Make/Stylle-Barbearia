import { Form } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import OtpCodeInput from '@/components/two-factor/otp-code-input';
import { Button } from '@/components/ui/button';
import { OTP_MAX_LENGTH } from '@/hooks/use-two-factor-auth';
import { confirm } from '@/routes/two-factor';

type Props = {
    onClose: () => void;
    onBack: () => void;
};

/** Segunda etapa do modal de 2FA: confirma o código do autenticador. */
export default function TwoFactorVerificationStep({ onClose, onBack }: Props) {
    const [code, setCode] = useState<string>('');
    const pinInputContainerRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        setTimeout(() => {
            pinInputContainerRef.current?.querySelector('input')?.focus();
        }, 0);
    }, []);

    return (
        <Form
            {...confirm.form()}
            onSuccess={() => onClose()}
            resetOnError
            resetOnSuccess
        >
            {({
                processing,
                errors,
            }: {
                processing: boolean;
                errors?: { confirmTwoFactorAuthentication?: { code?: string } };
            }) => (
                <div
                    ref={pinInputContainerRef}
                    className="relative w-full space-y-3"
                >
                    <OtpCodeInput
                        onChange={setCode}
                        disabled={processing}
                        error={errors?.confirmTwoFactorAuthentication?.code}
                    />

                    <div className="flex w-full space-x-5">
                        <Button
                            type="button"
                            variant="outline"
                            className="flex-1"
                            onClick={onBack}
                            disabled={processing}
                        >
                            Voltar
                        </Button>
                        <Button
                            type="submit"
                            className="flex-1"
                            disabled={
                                processing || code.length < OTP_MAX_LENGTH
                            }
                        >
                            Confirmar
                        </Button>
                    </div>
                </div>
            )}
        </Form>
    );
}
