import { Form, Head, setLayoutProps } from '@inertiajs/react';
import CampoDeCodigoDeAutenticacao from '@/components/auth/campo-de-codigo-de-autenticacao';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useDesafioDuasEtapas } from '@/hooks/use-desafio-duas-etapas';
import { store } from '@/routes/two-factor/login';

export default function TwoFactorChallenge() {
    const { showRecoveryInput, code, setCode, textos, toggleRecoveryMode } =
        useDesafioDuasEtapas();

    setLayoutProps({
        title: textos.title,
        description: textos.description,
    });

    return (
        <>
            <Head title="Autenticação em duas etapas" />

            <div className="space-y-6">
                <Form
                    {...store.form()}
                    className="space-y-4"
                    resetOnError
                    resetOnSuccess={!showRecoveryInput}
                >
                    {({ errors, processing, clearErrors }) => (
                        <>
                            {showRecoveryInput ? (
                                <>
                                    <Input
                                        name="recovery_code"
                                        type="text"
                                        placeholder="Digite o código de recuperação"
                                        autoFocus={showRecoveryInput}
                                        required
                                    />
                                    <InputError
                                        message={errors.recovery_code}
                                    />
                                </>
                            ) : (
                                <CampoDeCodigoDeAutenticacao
                                    code={code}
                                    onChange={(value) => setCode(value)}
                                    processing={processing}
                                    error={errors.code}
                                />
                            )}

                            <Button
                                type="submit"
                                className="w-full"
                                disabled={processing}
                            >
                                Continuar
                            </Button>

                            <div className="text-muted-foreground text-center text-sm">
                                <span>ou você pode </span>
                                <button
                                    type="button"
                                    className="text-foreground cursor-pointer underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                                    onClick={() =>
                                        toggleRecoveryMode(clearErrors)
                                    }
                                >
                                    {textos.toggleText}
                                </button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
