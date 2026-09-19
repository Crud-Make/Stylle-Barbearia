import { useState } from 'react';
import ClienteEscolhido from '@/components/agenda/cliente-escolhido';
import ClienteNovo from '@/components/agenda/cliente-novo';
import type { ErrosDoClienteNovo } from '@/components/agenda/cliente-novo';
import ClientesAchados from '@/components/agenda/clientes-achados';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { filtrarClientes } from '@/lib/busca';
import type { ClienteParaMarcarData } from '@/types';

/**
 * Cliente do horário: busca por nome ou telefone entre os cadastrados ou, se não aparece,
 * cadastro na hora (nome, aniversário e WhatsApp), feito junto com o horário.
 */
export default function EscolhaDeCliente({
    clientes,
    erro,
    errosDoNovo,
}: {
    clientes: ClienteParaMarcarData[] | undefined;
    erro?: string;
    errosDoNovo: ErrosDoClienteNovo;
}) {
    const [termo, setTermo] = useState('');
    const [escolhido, setEscolhido] = useState<ClienteParaMarcarData | null>(
        null,
    );
    const [novo, setNovo] = useState(false);

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca-cliente">Cliente</Label>
            <input
                type="hidden"
                name="cliente_id"
                value={escolhido?.id ?? ''}
            />

            {escolhido && (
                <ClienteEscolhido
                    cliente={escolhido}
                    aoTrocar={() => setEscolhido(null)}
                />
            )}
            {novo && (
                <ClienteNovo
                    nome={termo.trim()}
                    erros={errosDoNovo}
                    aoDesistir={() => setNovo(false)}
                />
            )}
            {!escolhido && !novo && (
                <>
                    <Input
                        id="busca-cliente"
                        value={termo}
                        onChange={(e) => setTermo(e.target.value)}
                        placeholder={
                            clientes
                                ? 'Digite o nome ou o telefone'
                                : 'Carregando clientes…'
                        }
                        disabled={!clientes}
                        autoComplete="off"
                    />
                    <ClientesAchados
                        clientes={filtrarClientes(clientes ?? [], termo)}
                        termo={termo}
                        aoEscolher={setEscolhido}
                        aoCadastrar={() => setNovo(true)}
                    />
                </>
            )}
            <InputError message={erro} />
        </div>
    );
}
