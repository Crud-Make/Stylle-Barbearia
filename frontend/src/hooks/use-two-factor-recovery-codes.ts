import { useCallback, useState } from 'react';
import type { HttpSubmit, SetErrors } from '@/hooks/use-two-factor-setup';
import { recoveryCodes } from '@/routes/two-factor';

/**
 * Códigos de recuperação do 2FA, buscados no servidor. Os erros vão para a lista
 * compartilhada de useTwoFactorAuth.
 */
export function useTwoFactorRecoveryCodes(
    submit: HttpSubmit,
    setErrors: SetErrors,
) {
    const [recoveryCodesList, setRecoveryCodesList] = useState<string[]>([]);

    const fetchRecoveryCodes = useCallback(async (): Promise<void> => {
        try {
            setErrors([]);
            const codes = (await submit(recoveryCodes())) as string[];
            setRecoveryCodesList(codes);
        } catch {
            setErrors((prev) => [
                ...prev,
                'Não foi possível carregar os códigos de recuperação.',
            ]);
            setRecoveryCodesList([]);
        }
    }, [submit, setErrors]);

    const resetRecoveryCodes = useCallback((): void => {
        setRecoveryCodesList([]);
    }, []);

    return { recoveryCodesList, fetchRecoveryCodes, resetRecoveryCodes };
}
