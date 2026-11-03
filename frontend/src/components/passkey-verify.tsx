import type { UrlMethodPair } from '@inertiajs/core';
import { router } from '@inertiajs/react';
import { usePasskeyVerify } from '@laravel/passkeys/react';
import { KeyRound } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { Spinner } from '@/components/ui/spinner';
import { mensagemDeErroDaChave } from '@/lib/passkeys';

type Props = {
    routes?: {
        options: UrlMethodPair;
        submit: UrlMethodPair;
    };
    label?: string;
    loadingLabel?: string;
    separator?: string;
    /** Separador acima do botão (o botão vem depois do formulário), em vez de abaixo. */
    separadorAntes?: boolean;
};

export default function PasskeyVerify({
    routes,
    label,
    loadingLabel,
    separator,
    separadorAntes = false,
}: Props = {}) {
    const { verify, isLoading, errorInstance, isSupported } = usePasskeyVerify({
        ...(routes && {
            routes: {
                options: routes.options.url,
                submit: routes.submit.url,
            },
        }),
        onSuccess: (response) => {
            router.visit(response.redirect ?? '/dashboard');
        },
    });
    const error = mensagemDeErroDaChave(errorInstance);

    if (!isSupported) {
        return null;
    }

    const divisoria = (
        <div className="relative my-6">
            <div className="absolute inset-0 flex items-center">
                <Separator className="w-full" />
            </div>
            <div className="relative flex justify-center text-xs uppercase">
                <span className="bg-background text-muted-foreground px-2">
                    {separator ?? 'Ou continue com e-mail'}
                </span>
            </div>
        </div>
    );

    return (
        <>
            {separadorAntes && divisoria}
            <div className="grid gap-2">
                <Button
                    type="button"
                    variant="outline"
                    className="w-full"
                    onClick={verify}
                    disabled={isLoading}
                >
                    {isLoading ? <Spinner /> : <KeyRound className="h-4 w-4" />}
                    {isLoading
                        ? (loadingLabel ?? 'Autenticando...')
                        : (label ?? 'Entrar com chave de acesso')}
                </Button>
                {error && (
                    <InputError message={error} className="text-center" />
                )}
            </div>
            {!separadorAntes && divisoria}
        </>
    );
}
