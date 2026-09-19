import { useState } from 'react';
import { useAcoesDaAgenda } from '@/components/agenda/acoes-da-agenda';
import ClienteEscolhido from '@/components/agenda/cliente-escolhido';
import ClienteNovo from '@/components/agenda/cliente-novo';
import type { ErrosDoClienteNovo } from '@/components/agenda/cliente-novo';
import ClientesAchados from '@/components/agenda/clientes-achados';
import TipoDeCliente from '@/components/agenda/tipo-de-cliente';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { filtrarClientes } from '@/lib/busca';
import type { ClienteParaMarcarData } from '@/types';

/**
 * Cliente do horário: "Já é cliente" busca por nome ou telefone entre os cadastrados; "Cliente
 * novo" cadastra na hora (nome, aniversário e WhatsApp), junto com o horário. Quem não aparece na
 * busca também pode ser cadastrado direto pela lista. O escolhido é lido da lista pelo id, para
 * aparecer já corrigido depois de editado.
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
    const [escolhidoId, setEscolhidoId] = useState<string | null>(null);
    const [novo, setNovo] = useState(false);
    const { editarCliente } = useAcoesDaAgenda();
    const escolhido = clientes?.find((c) => c.id === escolhidoId) ?? null;

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca-cliente">Cliente</Label>
            <TipoDeCliente
                novo={novo}
                aoMudar={(eNovo) => {
                    setNovo(eNovo);
                    setEscolhidoId(null);
                }}
            />
            <input
                type="hidden"
                name="cliente_id"
                value={escolhido?.id ?? ''}
            />

            {escolhido && (
                <ClienteEscolhido
                    cliente={escolhido}
                    aoTrocar={() => setEscolhidoId(null)}
                    aoEditar={() => editarCliente(escolhido.id)}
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
                        aoEscolher={(cliente) => setEscolhidoId(cliente.id)}
                        aoCadastrar={() => setNovo(true)}
                    />
                </>
            )}
            <InputError message={erro} />
        </div>
    );
}
