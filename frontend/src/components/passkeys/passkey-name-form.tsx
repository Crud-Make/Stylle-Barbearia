import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Props = {
    name: string;
    onNameChange: (name: string) => void;
    onSubmit: (e: FormEvent) => void;
    onCancel: () => void;
    isLoading: boolean;
    error: string | null;
};

/** Formulário com o nome da nova chave de acesso. */
export default function PasskeyNameForm({
    name,
    onNameChange,
    onSubmit,
    onCancel,
    isLoading,
    error,
}: Props) {
    return (
        <form
            onSubmit={onSubmit}
            className="border-border bg-muted/50 space-y-4 rounded-lg border p-4"
        >
            <div className="grid gap-2">
                <Label htmlFor="passkey-name">Nome da chave de acesso</Label>
                <Input
                    id="passkey-name"
                    type="text"
                    value={name}
                    onChange={(e) => onNameChange(e.target.value)}
                    placeholder="ex.: notebook do caixa, iPhone"
                    className="border-foreground/20 mt-1 block w-full"
                    autoFocus
                />
                <p className="text-muted-foreground text-xs">
                    O nome ajuda você a reconhecer esta chave depois.
                </p>
            </div>

            {error && <InputError message={error} />}

            <div className="flex gap-2">
                <Button type="submit" disabled={isLoading || !name.trim()}>
                    {isLoading ? 'Cadastrando...' : 'Cadastrar chave de acesso'}
                </Button>
                <Button type="button" variant="ghost" onClick={onCancel}>
                    Cancelar
                </Button>
            </div>
        </form>
    );
}
