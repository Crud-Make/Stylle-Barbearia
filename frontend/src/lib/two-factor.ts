/** Textos do modal de configuração do 2FA para cada situação. */
export type TwoFactorModalConfig = {
    title: string;
    description: string;
    buttonText: string;
};

export function twoFactorModalConfig(
    twoFactorEnabled: boolean,
    showVerificationStep: boolean,
): TwoFactorModalConfig {
    if (twoFactorEnabled) {
        return {
            title: 'Autenticação em duas etapas ativada',
            description:
                'A autenticação em duas etapas está ativada. Leia o QR code ou digite a chave de configuração no seu aplicativo autenticador.',
            buttonText: 'Fechar',
        };
    }

    if (showVerificationStep) {
        return {
            title: 'Confirme o código de autenticação',
            description:
                'Digite o código de 6 dígitos do seu aplicativo autenticador',
            buttonText: 'Continuar',
        };
    }

    return {
        title: 'Ativar autenticação em duas etapas',
        description:
            'Para terminar de ativar a autenticação em duas etapas, leia o QR code ou digite a chave de configuração no seu aplicativo autenticador',
        buttonText: 'Continuar',
    };
}
