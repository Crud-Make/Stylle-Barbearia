import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Props = {
    defaultValue?: string | null;
    error?: string;
    tabIndex?: number;
};

/** Nome de usuário para entrar sem digitar e-mail: curto, minúsculo, sem espaço nem acento. */
export default function CampoDeUsuario({
    defaultValue,
    error,
    tabIndex,
}: Props) {
    return (
        <div className="grid gap-2">
            <Label htmlFor="usuario">Usuário para entrar</Label>
            <Input
                id="usuario"
                name="usuario"
                defaultValue={defaultValue ?? ''}
                tabIndex={tabIndex}
                autoComplete="username"
                autoCapitalize="none"
                spellCheck={false}
                placeholder="ex.: luan"
            />
            <p className="text-muted-foreground text-xs">
                Letras minúsculas, números, ponto ou sublinhado. Você entra com
                ele ou com o e-mail.
            </p>
            <InputError message={error} />
        </div>
    );
}
