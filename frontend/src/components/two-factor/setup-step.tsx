import AlertError from '@/components/alert-error';
import ManualSetupKey from '@/components/two-factor/manual-setup-key';
import QrCode from '@/components/two-factor/qr-code';
import { Button } from '@/components/ui/button';

type Props = {
    qrCodeSvg: string | null;
    manualSetupKey: string | null;
    buttonText: string;
    onNextStep: () => void;
    errors: string[];
};

/** Primeira etapa do modal de 2FA: QR code ou chave manual. */
export default function TwoFactorSetupStep({
    qrCodeSvg,
    manualSetupKey,
    buttonText,
    onNextStep,
    errors,
}: Props) {
    if (errors?.length) {
        return <AlertError errors={errors} />;
    }

    return (
        <>
            <QrCode qrCodeSvg={qrCodeSvg} />

            <div className="flex w-full space-x-5">
                <Button className="w-full" onClick={onNextStep}>
                    {buttonText}
                </Button>
            </div>

            <div className="relative flex w-full items-center justify-center">
                <div className="bg-border absolute inset-0 top-1/2 h-px w-full" />
                <span className="bg-card relative px-2 py-1">
                    ou digite o código manualmente
                </span>
            </div>

            <ManualSetupKey manualSetupKey={manualSetupKey} />
        </>
    );
}
