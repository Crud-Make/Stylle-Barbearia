import { Link } from '@inertiajs/react';
import { send } from '@/routes/verification';

/** Aviso de e-mail ainda não confirmado, com o link para reenviar a confirmação. */
export default function AvisoDeEmailNaoVerificado({
    status,
}: {
    status?: string;
}) {
    return (
        <div>
            <p className="text-muted-foreground -mt-4 text-sm">
                Seu e-mail ainda não foi confirmado.{' '}
                <Link
                    href={send()}
                    as="button"
                    className="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                >
                    Clique aqui para reenviar o e-mail de confirmação.
                </Link>
            </p>

            {status === 'verification-link-sent' && (
                <div className="mt-2 text-sm font-medium text-green-600">
                    Enviamos um novo link de confirmação para o seu e-mail.
                </div>
            )}
        </div>
    );
}
