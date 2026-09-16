import { Form } from '@inertiajs/react';
import { useRef } from 'react';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import CampoDeSenha from '@/components/settings/campo-de-senha';
import { Button } from '@/components/ui/button';

/** Formulário de troca de senha; em erro, o foco volta para o campo que falhou. */
export default function FormularioDeSenha({
    passwordRules,
}: {
    passwordRules: string;
}) {
    const passwordInput = useRef<HTMLInputElement>(null);
    const currentPasswordInput = useRef<HTMLInputElement>(null);

    return (
        <Form
            {...SecurityController.update.form()}
            options={{
                preserveScroll: true,
            }}
            resetOnError={[
                'password',
                'password_confirmation',
                'current_password',
            ]}
            resetOnSuccess
            onError={(errors) => {
                if (errors.password) {
                    passwordInput.current?.focus();
                }

                if (errors.current_password) {
                    currentPasswordInput.current?.focus();
                }
            }}
            className="space-y-6"
        >
            {({ errors, processing }) => (
                <>
                    <CampoDeSenha
                        name="current_password"
                        rotulo="Senha atual"
                        autoComplete="current-password"
                        ref={currentPasswordInput}
                        erro={errors.current_password}
                    />

                    <CampoDeSenha
                        name="password"
                        rotulo="Nova senha"
                        autoComplete="new-password"
                        ref={passwordInput}
                        erro={errors.password}
                        passwordRules={passwordRules}
                    />

                    <CampoDeSenha
                        name="password_confirmation"
                        rotulo="Confirmar senha"
                        autoComplete="new-password"
                        erro={errors.password_confirmation}
                        passwordRules={passwordRules}
                    />

                    <div className="flex items-center gap-4">
                        <Button
                            disabled={processing}
                            data-test="update-password-button"
                        >
                            Salvar
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}
