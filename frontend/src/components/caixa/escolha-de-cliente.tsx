import { Search } from 'lucide-react';
import { useState } from 'react';
import {
    AvisoDeClienteNovo,
    CamposDaEscolha,
    ClienteMarcado,
    escolhaAoSalvar,
} from '@/components/caixa/cliente-marcado';
import type { Escolha } from '@/components/caixa/cliente-marcado';
import ClientesDoCaixa from '@/components/caixa/clientes-do-caixa';
import TelefoneDoClienteNovo from '@/components/caixa/telefone-do-cliente-novo';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { normalizarBusca } from '@/lib/reais-digitados';
import { clientePeloTelefone, telefoneContem } from '@/lib/telefone';
import type { OpcaoDeClienteData } from '@/types';

const LIMITE = 5;

function combina(cliente: OpcaoDeClienteData, termo: string): boolean {
    return (
        normalizarBusca(cliente.nome).includes(normalizarBusca(termo)) ||
        (cliente.telefone !== null && telefoneContem(cliente.telefone, termo))
    );
}

/** Campo da busca; Enter escolhe quando só um cliente aparece. */
function CampoDeBusca({
    busca,
    aoDigitar,
    aoConfirmar,
}: {
    busca: string;
    aoDigitar: (texto: string) => void;
    aoConfirmar: () => void;
}) {
    return (
        <div className="relative">
            <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2" />
            <Input
                id="busca_cliente"
                value={busca}
                onChange={(e) => aoDigitar(e.target.value)}
                onKeyDown={(e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        aoConfirmar();
                    }
                }}
                placeholder="Busque por nome ou telefone, ou digite um nome novo"
                autoComplete="off"
                className="h-11 pl-9 text-base"
            />
        </div>
    );
}

/**
 * Cliente opcional: busca por nome ou telefone (em qualquer formato) entre os cadastrados, e o
 * número inteiro de um cliente já o escolhe; ou cadastra o nome digitado, com WhatsApp opcional (o
 * servidor cria o cliente ao salvar). Sem ninguém escolhido, o nome digitado é salvo como cliente
 * novo do mesmo jeito. Nome igual não é o mesmo cliente. Sem nada digitado, "Sem cadastro".
 */
export default function EscolhaDeCliente({
    clientes,
    erro,
    inicial = null,
    aoMudar,
    rotulo = 'Cliente (opcional)',
}: {
    clientes: OpcaoDeClienteData[];
    erro?: string;
    inicial?: OpcaoDeClienteData | null;
    /** Avisa o cliente cadastrado escolhido (null sem cliente ou com nome novo). */
    aoMudar?: (cliente: OpcaoDeClienteData | null) => void;
    rotulo?: string;
}) {
    const [busca, setBusca] = useState('');
    const [escolha, setEscolha] = useState<Escolha | null>(
        inicial === null ? null : { cliente: inicial },
    );
    const termo = busca.trim();
    const achados =
        termo === ''
            ? []
            : clientes.filter((c) => combina(c, termo)).slice(0, LIMITE);
    const escolher = (nova: Escolha | null) => {
        setEscolha(nova);
        setBusca('');
        aoMudar?.(nova !== null && 'cliente' in nova ? nova.cliente : null);
    };

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca_cliente">{rotulo}</Label>
            <CamposDaEscolha escolha={escolhaAoSalvar(escolha, termo)} />
            {escolha !== null ? (
                <ClienteMarcado
                    escolha={escolha}
                    aoTrocar={() => escolher(null)}
                />
            ) : (
                <CampoDeBusca
                    busca={busca}
                    aoDigitar={(texto) => {
                        const dono = clientePeloTelefone(clientes, texto);

                        if (dono) {
                            escolher({ cliente: dono });
                        } else {
                            setBusca(texto);
                        }
                    }}
                    aoConfirmar={() => {
                        if (achados.length === 1) {
                            escolher({ cliente: achados[0] });
                        }
                    }}
                />
            )}
            {escolha !== null && 'novo' in escolha && (
                <TelefoneDoClienteNovo
                    clientes={clientes}
                    aoUsar={(cliente) => escolher({ cliente })}
                />
            )}
            {escolha === null && termo !== '' && (
                <ClientesDoCaixa
                    achados={achados}
                    termo={termo}
                    aoEscolher={(cliente) => escolher({ cliente })}
                    aoCadastrar={(novo) => escolher({ novo })}
                />
            )}
            {escolha === null && <AvisoDeClienteNovo termo={termo} />}
            <InputError message={erro} />
        </div>
    );
}
