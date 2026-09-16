import { useEffect, useRef, useState } from 'react';
import Heading from '@/components/heading';
import TwoFactorDisabled from '@/components/two-factor/two-factor-disabled';
import TwoFactorEnabled from '@/components/two-factor/two-factor-enabled';
import TwoFactorSetupModal from '@/components/two-factor-setup-modal';
import { useTwoFactorAuth } from '@/hooks/use-two-factor-auth';

export type Props = {
    canManageTwoFactor?: boolean;
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
};

export default function ManageTwoFactor(props: Props) {
    const requiresConfirmation = props.requiresConfirmation ?? false;
    const twoFactorEnabled = props.twoFactorEnabled ?? false;

    const twoFactor = useTwoFactorAuth();
    const { clearTwoFactorAuthData } = twoFactor;
    const [showSetupModal, setShowSetupModal] = useState<boolean>(false);
    const prevTwoFactorEnabled = useRef(twoFactorEnabled);

    useEffect(() => {
        if (prevTwoFactorEnabled.current && !twoFactorEnabled) {
            clearTwoFactorAuthData();
        }

        prevTwoFactorEnabled.current = twoFactorEnabled;
    }, [twoFactorEnabled, clearTwoFactorAuthData]);

    if (!(props.canManageTwoFactor ?? false)) {
        return null;
    }

    return (
        <div className="space-y-6">
            <Heading
                variant="small"
                title="Autenticação em duas etapas"
                description="Gerencie a autenticação em duas etapas da sua conta"
            />
            {twoFactorEnabled ? (
                <TwoFactorEnabled
                    recoveryCodesList={twoFactor.recoveryCodesList}
                    fetchRecoveryCodes={twoFactor.fetchRecoveryCodes}
                    errors={twoFactor.errors}
                />
            ) : (
                <TwoFactorDisabled
                    hasSetupData={twoFactor.hasSetupData}
                    onOpenSetup={() => setShowSetupModal(true)}
                />
            )}

            <TwoFactorSetupModal
                isOpen={showSetupModal}
                onClose={() => setShowSetupModal(false)}
                requiresConfirmation={requiresConfirmation}
                twoFactorEnabled={twoFactorEnabled}
                qrCodeSvg={twoFactor.qrCodeSvg}
                manualSetupKey={twoFactor.manualSetupKey}
                clearSetupData={twoFactor.clearSetupData}
                fetchSetupData={twoFactor.fetchSetupData}
                errors={twoFactor.errors}
            />
        </div>
    );
}
