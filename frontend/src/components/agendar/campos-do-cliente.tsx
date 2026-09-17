import { useState } from 'react';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { mascararWhatsapp } from '@/lib/agendar';

/** Nome e WhatsApp; o número ganha a máscara enquanto é digitado. */
export default function CamposDoCliente({
    errors,
}: {
    errors: { nome?: string; telefone?: string };
}) {
    const [whatsapp, setWhatsapp] = useState('');

    return (
        <>
            <div className="grid gap-2">
                <Label htmlFor="nome">Seu nome</Label>
                <Input
                    id="nome"
                    name="nome"
                    autoComplete="name"
                    maxLength={80}
                    required
                />
                <InputError message={errors.nome} />
            </div>
            <div className="grid gap-2">
                <Label htmlFor="telefone">WhatsApp</Label>
                <Input
                    id="telefone"
                    name="telefone"
                    type="tel"
                    inputMode="numeric"
                    autoComplete="tel-national"
                    placeholder="(61) 99999-8888"
                    value={whatsapp}
                    onChange={(e) =>
                        setWhatsapp(mascararWhatsapp(e.target.value))
                    }
                    required
                />
                <InputError message={errors.telefone} />
            </div>
        </>
    );
}
