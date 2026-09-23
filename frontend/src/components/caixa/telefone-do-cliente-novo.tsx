import { useState } from 'react';
import TelefoneConhecido from '@/components/clientes/telefone-conhecido';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { clientePeloTelefone } from '@/lib/telefone';
import type { OpcaoDeClienteData } from '@/types';

/**
 * WhatsApp opcional do cliente novo no caixa: é o que separa dois clientes com o mesmo nome.
 * Número que já é de alguém avisa e oferece usar o cadastro dele.
 */
export default function TelefoneDoClienteNovo({
    clientes,
    aoUsar,
}: {
    clientes: OpcaoDeClienteData[];
    aoUsar: (cliente: OpcaoDeClienteData) => void;
}) {
    const [telefone, setTelefone] = useState('');
    const conhecido = clientePeloTelefone(clientes, telefone);

    return (
        <div className="grid gap-2">
            <Label htmlFor="cliente_novo_telefone">WhatsApp (opcional)</Label>
            <Input
                id="cliente_novo_telefone"
                name="cliente_novo_telefone"
                type="tel"
                inputMode="tel"
                autoComplete="off"
                placeholder="(61) 99999-8888"
                value={telefone}
                onChange={(e) => setTelefone(e.target.value)}
                className="h-11 text-base"
            />
            {conhecido && (
                <TelefoneConhecido
                    cliente={conhecido}
                    aoUsar={() => aoUsar(conhecido)}
                />
            )}
        </div>
    );
}
