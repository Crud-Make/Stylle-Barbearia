import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Label } from '@/components/ui/label';

/**
 * Campos da senha do Financeiro: só a senha para entrar, ou a senha nova digitada duas vezes
 * (criar na primeira entrada, ou trocar).
 */
export default function CamposDaSenha({
    id,
    nova,
    erro,
}: {
    id: string;
    nova: boolean;
    erro?: string;
}) {
    return (
        <>
            <div className="grid gap-2">
                <Label htmlFor={id}>{nova ? 'Senha nova' : 'Senha'}</Label>
                <PasswordInput
                    id={id}
                    name="senha"
                    autoComplete={nova ? 'new-password' : 'off'}
                    autoFocus
                />
                <InputError message={erro} />
            </div>
            {nova && (
                <div className="grid gap-2">
                    <Label htmlFor={`${id}-de-novo`}>Digite de novo</Label>
                    <PasswordInput
                        id={`${id}-de-novo`}
                        name="senha_confirmation"
                        autoComplete="new-password"
                    />
                </div>
            )}
        </>
    );
}
