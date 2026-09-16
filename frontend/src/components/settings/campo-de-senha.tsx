import type { Ref } from 'react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Label } from '@/components/ui/label';

type Props = {
    name: string;
    rotulo: string;
    autoComplete: 'current-password' | 'new-password';
    erro?: string;
    passwordRules?: string;
    ref?: Ref<HTMLInputElement>;
};

/** Campo de senha com rótulo e erro; o id e o placeholder repetem o name e o rótulo. */
export default function CampoDeSenha({
    name,
    rotulo,
    autoComplete,
    erro,
    passwordRules,
    ref,
}: Props) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={name}>{rotulo}</Label>

            <PasswordInput
                id={name}
                ref={ref}
                name={name}
                className="mt-1 block w-full"
                autoComplete={autoComplete}
                placeholder={rotulo}
                passwordrules={passwordRules}
            />

            <InputError message={erro} />
        </div>
    );
}
