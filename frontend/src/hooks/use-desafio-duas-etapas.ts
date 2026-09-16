import { useState } from 'react';

type Textos = {
    title: string;
    description: string;
    toggleText: string;
};

const textosDoCodigoDeRecuperacao: Textos = {
    title: 'Código de recuperação',
    description:
        'Confirme o acesso à sua conta digitando um dos seus códigos de recuperação.',
    toggleText: 'entrar com um código de autenticação',
};

const textosDoCodigoDeAutenticacao: Textos = {
    title: 'Código de autenticação',
    description:
        'Digite o código de autenticação gerado pelo seu aplicativo autenticador.',
    toggleText: 'entrar com um código de recuperação',
};

/**
 * Estado da tela de desafio de duas etapas: alterna entre o código do aplicativo autenticador e
 * o código de recuperação, com os textos de cada modo e o código digitado no campo OTP.
 */
export function useDesafioDuasEtapas() {
    const [showRecoveryInput, setShowRecoveryInput] = useState<boolean>(false);
    const [code, setCode] = useState<string>('');

    const textos = showRecoveryInput
        ? textosDoCodigoDeRecuperacao
        : textosDoCodigoDeAutenticacao;

    const toggleRecoveryMode = (clearErrors: () => void): void => {
        setShowRecoveryInput(!showRecoveryInput);
        clearErrors();
        setCode('');
    };

    return { showRecoveryInput, code, setCode, textos, toggleRecoveryMode };
}
