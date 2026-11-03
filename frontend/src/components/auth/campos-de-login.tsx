import InputError from '@/components/input-error';
import PasskeyVerify from '@/components/passkey-verify';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { request } from '@/routes/password';

type Props = {
    errors: Partial<Record<'login' | 'password', string>>;
    processing: boolean;
    canResetPassword: boolean;
};

/**
 * Campos do formulário de login (usuário ou e-mail, senha e "lembrar de mim"), a entrada pela
 * digital (chave de acesso) e o link de criar conta.
 */
export default function CamposDeLogin({
    errors,
    processing,
    canResetPassword,
}: Props) {
    return (
        <>
            <div className="grid gap-6">
                <div className="grid gap-2">
                    <Label htmlFor="login">Usuário</Label>
                    <Input
                        id="login"
                        type="text"
                        name="login"
                        required
                        autoFocus
                        tabIndex={1}
                        autoComplete="username webauthn"
                        autoCapitalize="none"
                        spellCheck={false}
                        placeholder="seu usuário ou e-mail"
                    />
                    <InputError message={errors.login} />
                </div>

                <div className="grid gap-2">
                    <div className="flex items-center">
                        <Label htmlFor="password">Senha</Label>
                        {canResetPassword && (
                            <TextLink
                                href={request()}
                                className="ml-auto text-sm"
                                tabIndex={5}
                            >
                                Esqueceu a senha?
                            </TextLink>
                        )}
                    </div>
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        tabIndex={2}
                        autoComplete="current-password"
                        placeholder="Senha"
                    />
                    <InputError message={errors.password} />
                </div>

                <div className="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" tabIndex={3} />
                    <Label htmlFor="remember">Lembrar de mim</Label>
                </div>

                <Button
                    type="submit"
                    size="lg"
                    className="mt-4 w-full"
                    tabIndex={4}
                    disabled={processing}
                    data-test="login-button"
                >
                    {processing && <Spinner />}
                    Entrar
                </Button>

                <PasskeyVerify
                    separadorAntes
                    separator="ou"
                    label="Entrar com a digital"
                />
            </div>

            <div className="text-muted-foreground text-center text-sm">
                Não tem conta?{' '}
                <TextLink href={register()} tabIndex={5}>
                    Criar conta
                </TextLink>
            </div>
        </>
    );
}
