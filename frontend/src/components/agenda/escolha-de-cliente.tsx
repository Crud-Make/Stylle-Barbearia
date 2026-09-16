import { useState } from 'react';
import ClienteEscolhido from '@/components/agenda/cliente-escolhido';
import ClientesAchados from '@/components/agenda/clientes-achados';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { filtrarClientes } from '@/lib/agenda';
import type { ClienteParaMarcarData } from '@/types';

/** Busca de cliente cadastrado por nome ou telefone. Vazio = cliente sem cadastro. */
export default function EscolhaDeCliente({
    clientes,
    erro,
}: {
    clientes: ClienteParaMarcarData[] | undefined;
    erro?: string;
}) {
    const [termo, setTermo] = useState('');
    const [escolhido, setEscolhido] = useState<ClienteParaMarcarData | null>(
        null,
    );

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca-cliente">Cliente</Label>
            <input
                type="hidden"
                name="cliente_id"
                value={escolhido?.id ?? ''}
            />

            {escolhido ? (
                <ClienteEscolhido
                    cliente={escolhido}
                    aoTrocar={() => setEscolhido(null)}
                />
            ) : (
                <>
                    <Input
                        id="busca-cliente"
                        value={termo}
                        onChange={(e) => setTermo(e.target.value)}
                        placeholder={
                            clientes
                                ? 'Nome ou telefone'
                                : 'Carregando clientes…'
                        }
                        disabled={!clientes}
                        autoComplete="off"
                    />
                    <ClientesAchados
                        clientes={filtrarClientes(clientes ?? [], termo)}
                        aoEscolher={setEscolhido}
                    />
                    <p className="text-muted-foreground text-xs">
                        Sem cadastro? Deixe em branco e escreva o nome na
                        observação.
                    </p>
                </>
            )}
            <InputError message={erro} />
        </div>
    );
}
