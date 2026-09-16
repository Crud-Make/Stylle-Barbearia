import type { useHttp } from '@inertiajs/react';
import type { Dispatch, SetStateAction } from 'react';
import { useCallback, useState } from 'react';
import { qrCode, secretKey } from '@/routes/two-factor';

export type HttpSubmit = ReturnType<typeof useHttp>['submit'];
export type SetErrors = Dispatch<SetStateAction<string[]>>;

/**
 * Dados de configuração do 2FA (QR code e chave manual), buscados no servidor.
 * Os erros vão para a lista compartilhada de useTwoFactorAuth.
 */
export function useTwoFactorSetup(submit: HttpSubmit, setErrors: SetErrors) {
    const [qrCodeSvg, setQrCodeSvg] = useState<string | null>(null);
    const [manualSetupKey, setManualSetupKey] = useState<string | null>(null);

    const fetchQrCode = useCallback(async (): Promise<void> => {
        try {
            const { svg } = (await submit(qrCode())) as {
                svg: string;
                url: string;
            };

            setQrCodeSvg(svg);
        } catch {
            setErrors((prev) => [
                ...prev,
                'Não foi possível carregar o QR code.',
            ]);
            setQrCodeSvg(null);
        }
    }, [submit, setErrors]);

    const fetchSetupKey = useCallback(async (): Promise<void> => {
        try {
            const { secretKey: key } = (await submit(secretKey())) as {
                secretKey: string;
            };

            setManualSetupKey(key);
        } catch {
            setErrors((prev) => [
                ...prev,
                'Não foi possível carregar a chave de configuração.',
            ]);
            setManualSetupKey(null);
        }
    }, [submit, setErrors]);

    const resetSetupData = useCallback((): void => {
        setManualSetupKey(null);
        setQrCodeSvg(null);
    }, []);

    const fetchSetupData = useCallback(async (): Promise<void> => {
        try {
            setErrors([]);
            await Promise.all([fetchQrCode(), fetchSetupKey()]);
        } catch {
            resetSetupData();
        }
    }, [fetchQrCode, fetchSetupKey, resetSetupData, setErrors]);

    return {
        qrCodeSvg,
        manualSetupKey,
        fetchQrCode,
        fetchSetupKey,
        fetchSetupData,
        resetSetupData,
    };
}
