import { usePasskeyRegister } from '@laravel/passkeys/react';
import { useState } from 'react';
import PasskeyNameForm from '@/components/passkeys/passkey-name-form';
import { Button } from '@/components/ui/button';
import { nomeDoDispositivo } from '@/lib/dispositivo';
import { mensagemDeErroDaChave } from '@/lib/passkeys';

type Props = {
    onSuccess: () => void;
};

export default function PasskeyRegistration({ onSuccess }: Props) {
    const [name, setName] = useState(() =>
        nomeDoDispositivo(navigator.userAgent),
    );
    const [showForm, setShowForm] = useState(false);
    const { register, isLoading, errorInstance, isSupported } =
        usePasskeyRegister({
            onSuccess: () => {
                setName('');
                setShowForm(false);
                onSuccess();
            },
        });

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();

        if (!name.trim()) {
            return;
        }

        await register(name);
    };

    const handleCancel = () => {
        setShowForm(false);
        setName('');
    };

    if (!isSupported) {
        return (
            <div className="text-muted-foreground text-sm">
                Este navegador não aceita chaves de acesso.
            </div>
        );
    }

    if (!showForm) {
        return (
            <Button variant="outline" onClick={() => setShowForm(true)}>
                Adicionar chave de acesso
            </Button>
        );
    }

    return (
        <PasskeyNameForm
            name={name}
            onNameChange={setName}
            onSubmit={handleSubmit}
            onCancel={handleCancel}
            isLoading={isLoading}
            error={mensagemDeErroDaChave(errorInstance)}
        />
    );
}
