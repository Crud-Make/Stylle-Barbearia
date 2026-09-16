import { useHttp } from '@inertiajs/react';
import { useCallback, useState } from 'react';
import { useTwoFactorRecoveryCodes } from '@/hooks/use-two-factor-recovery-codes';
import { useTwoFactorSetup } from '@/hooks/use-two-factor-setup';

export type UseTwoFactorAuthReturn = {
    qrCodeSvg: string | null;
    manualSetupKey: string | null;
    recoveryCodesList: string[];
    hasSetupData: boolean;
    errors: string[];
    clearErrors: () => void;
    clearSetupData: () => void;
    clearTwoFactorAuthData: () => void;
    fetchQrCode: () => Promise<void>;
    fetchSetupKey: () => Promise<void>;
    fetchSetupData: () => Promise<void>;
    fetchRecoveryCodes: () => Promise<void>;
};

export const OTP_MAX_LENGTH = 6;

export const useTwoFactorAuth = (): UseTwoFactorAuthReturn => {
    const { submit } = useHttp();
    const [errors, setErrors] = useState<string[]>([]);
    const setup = useTwoFactorSetup(submit, setErrors);
    const recovery = useTwoFactorRecoveryCodes(submit, setErrors);
    const { resetSetupData } = setup;
    const { resetRecoveryCodes } = recovery;

    const clearErrors = useCallback((): void => {
        setErrors([]);
    }, []);

    const clearSetupData = useCallback((): void => {
        resetSetupData();
        setErrors([]);
    }, [resetSetupData]);

    const clearTwoFactorAuthData = useCallback((): void => {
        resetSetupData();
        setErrors([]);
        resetRecoveryCodes();
    }, [resetSetupData, resetRecoveryCodes]);

    return {
        qrCodeSvg: setup.qrCodeSvg,
        manualSetupKey: setup.manualSetupKey,
        recoveryCodesList: recovery.recoveryCodesList,
        hasSetupData: setup.qrCodeSvg !== null && setup.manualSetupKey !== null,
        errors,
        clearErrors,
        clearSetupData,
        clearTwoFactorAuthData,
        fetchQrCode: setup.fetchQrCode,
        fetchSetupKey: setup.fetchSetupKey,
        fetchSetupData: setup.fetchSetupData,
        fetchRecoveryCodes: recovery.fetchRecoveryCodes,
    };
};
