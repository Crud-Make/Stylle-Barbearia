import { useState } from 'react';
import { useAcoesDaAgenda } from '@/components/agenda/acoes-da-agenda';
import ClienteEscolhido from '@/components/agenda/cliente-escolhido';
import ClienteNovo from '@/components/agenda/cliente-novo';
import ClientePeloNomeDigitado from '@/components/agenda/cliente-pelo-nome-digitado';
import type { ErrosDoClienteNovo } from '@/components/agenda/cliente-novo';
import ClientesAchados from '@/components/agenda/clientes-achados';
import TipoDeCliente from '@/components/agenda/tipo-de-cliente';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { filtrarClientes } from '@/lib/busca';
import { clientePeloTelefone } from '@/lib/telefone';
import type { ClienteParaMarcarData } from '@/types';

/** A busca entre os cadastrados e o que ela achou. */
function BuscaDeCliente({
    clientes,
    termo,
    aoDigitar,
    aoEscolher,
    aoCadastrar,
}: {
    clientes: ClienteParaMarcarData[] | undefined;
    termo: string;
    aoDigitar: (texto: string) => void;
    aoEscolher: (cliente: ClienteParaMarcarData) => void;
    aoCadastrar: () => void;
}) {
    return (
        <>
            <Input
                id="busca-cliente"
                value={termo}
                onChange={(e) => aoDigitar(e.target.value)}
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
                aoEscolher={aoEscolher}
                aoCadastrar={aoCadastrar}
            />
            <ClientePeloNomeDigitado termo={termo} />
        </>
    );
}

/**
 * Cliente do horário: "Já é cliente" busca por nome ou telefone entre os cadastrados, e o número
 * inteiro de um cliente já o escolhe (é o que separa dois "João"); "Cliente novo" cadastra na hora
 * (nome, aniversário e WhatsApp), junto com o horário. Quem não aparece na busca também pode ser
 * cadastrado direto pela lista; se ninguém for escolhido, o nome digitado é salvo como cliente novo
 * ao marcar (sem nome, o horário fica sem cliente). O escolhido é lido da lista pelo id, para aparecer já corrigido
 * depois de editado.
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
                    aoEditar={
                        editarCliente ? () => editarCliente(escolhido.id) : null
                    }
                />
            )}
            {novo && (
                <ClienteNovo
                    busca={termo.trim()}
                    clientes={clientes ?? []}
                    erros={errosDoNovo}
                    aoDesistir={() => setNovo(false)}
                    aoUsar={(cliente) => {
                        setNovo(false);
                        setEscolhidoId(cliente.id);
                    }}
                />
            )}
            {!escolhido && !novo && (
                <BuscaDeCliente
                    clientes={clientes}
                    termo={termo}
                    aoDigitar={(texto) => {
                        setTermo(texto);
                        setEscolhidoId(
                            clientePeloTelefone(clientes ?? [], texto)?.id ??
                                null,
                        );
                    }}
                    aoEscolher={(cliente) => setEscolhidoId(cliente.id)}
                    aoCadastrar={() => setNovo(true)}
                />
            )}
            <InputError message={erro} />
        </div>
    );
}
