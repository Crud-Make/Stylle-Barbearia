import CampoDeUsuario from '@/components/auth/campo-de-usuario';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';

type Props = {
    errors: Partial<
        Record<
            'name' | 'usuario' | 'email' | 'password' | 'password_confirmation',
            string
        >
    >;
    processing: boolean;
    passwordRules: string;
};

/** Campos do formulário de criação de conta, com o link para quem já tem conta. */
export default function CamposDeCadastro({
    errors,
    processing,
    passwordRules,
}: Props) {
    return (
        <>
            <div className="grid gap-6">
                <div className="grid gap-2">
                    <Label htmlFor="name">Nome</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autoFocus
                        tabIndex={1}
                        autoComplete="name"
                        name="name"
                        placeholder="Nome completo"
                    />
                    <InputError message={errors.name} className="mt-2" />
                </div>

                <CampoDeUsuario error={errors.usuario} tabIndex={2} />

                <div className="grid gap-2">
                    <Label htmlFor="email">E-mail</Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        tabIndex={2}
                        autoComplete="email"
                        name="email"
                        placeholder="email@exemplo.com"
                    />
                    <InputError message={errors.email} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="password">Senha</Label>
                    <PasswordInput
                        id="password"
                        required
                        tabIndex={3}
                        autoComplete="new-password"
                        name="password"
                        placeholder="Senha"
                        passwordrules={passwordRules}
                    />
                    <InputError message={errors.password} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="password_confirmation">
                        Confirmar senha
                    </Label>
                    <PasswordInput
                        id="password_confirmation"
                        required
                        tabIndex={4}
                        autoComplete="new-password"
                        name="password_confirmation"
                        placeholder="Confirmar senha"
                        passwordrules={passwordRules}
                    />
                    <InputError message={errors.password_confirmation} />
                </div>

                <Button
                    type="submit"
                    className="mt-2 w-full"
                    tabIndex={5}
                    data-test="register-user-button"
                >
                    {processing && <Spinner />}
                    Criar conta
                </Button>
            </div>

            <LinkParaEntrar />
        </>
    );
}

function LinkParaEntrar() {
    return (
        <div className="text-muted-foreground text-center text-sm">
            Já tem conta?{' '}
            <TextLink href={login()} tabIndex={6}>
                Entrar
            </TextLink>
        </div>
    );
}
