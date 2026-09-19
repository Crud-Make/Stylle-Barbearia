import { Search, UserRound, X } from 'lucide-react';
import { useState } from 'react';
import ClientesDoCaixa from '@/components/caixa/clientes-do-caixa';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { normalizarBusca } from '@/lib/reais-digitados';
import type { OpcaoDeClienteData } from '@/types';

const LIMITE = 5;

/** O cliente escolhido na busca ou só o nome digitado de quem ainda não tem cadastro. */
type Escolha = { cliente: OpcaoDeClienteData } | { novo: string };

function ClienteMarcado({
    escolha,
    aoTrocar,
}: {
    escolha: Escolha;
    aoTrocar: () => void;
}) {
    return (
        <div className="bg-muted/50 flex h-11 items-center gap-2 rounded-md border px-3">
            <UserRound className="text-muted-foreground size-4" />
            <span className="flex-1 truncate font-medium">
                {'cliente' in escolha ? escolha.cliente.nome : escolha.novo}
                {'novo' in escolha && (
                    <span className="text-muted-foreground font-normal">
                        {' '}
                        · cliente novo
                    </span>
                )}
            </span>
            <Button
                type="button"
                variant="ghost"
                size="icon"
                onClick={aoTrocar}
                aria-label="Trocar cliente"
            >
                <X />
            </Button>
        </div>
    );
}

/** O que vai para o servidor: o id do cliente escolhido ou o nome de quem ainda não tem cadastro. */
function CamposDaEscolha({ escolha }: { escolha: Escolha | null }) {
    return (
        <>
            <input
                type="hidden"
                name="cliente_id"
                value={
                    escolha !== null && 'cliente' in escolha
                        ? escolha.cliente.id
                        : ''
                }
            />
            <input
                type="hidden"
                name="cliente_novo"
                value={
                    escolha !== null && 'novo' in escolha ? escolha.novo : ''
                }
            />
        </>
    );
}

function combina(cliente: OpcaoDeClienteData, termo: string): boolean {
    const digitos = termo.replace(/\D/g, '');

    return (
        normalizarBusca(cliente.nome).includes(normalizarBusca(termo)) ||
        (digitos !== '' && (cliente.telefone ?? '').includes(digitos))
    );
}

/**
 * Cliente opcional: busca por nome ou telefone entre os cadastrados, ou cadastra o nome digitado
 * (o servidor cria o cliente ao salvar). Sem escolha, "Sem cadastro".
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
            <CamposDaEscolha escolha={escolha} />
            {escolha !== null ? (
                <ClienteMarcado
                    escolha={escolha}
                    aoTrocar={() => escolher(null)}
                />
            ) : (
                <div className="relative">
                    <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                    <Input
                        id="busca_cliente"
                        value={busca}
                        onChange={(e) => setBusca(e.target.value)}
                        onKeyDown={(e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();

                                if (achados.length === 1) {
                                    escolher({ cliente: achados[0] });
                                }
                            }
                        }}
                        placeholder="Busque por nome ou telefone, ou digite um nome novo"
                        autoComplete="off"
                        className="h-11 pl-9 text-base"
                    />
                </div>
            )}
            {escolha === null && termo !== '' && (
                <ClientesDoCaixa
                    achados={achados}
                    termo={termo}
                    aoEscolher={(cliente) => escolher({ cliente })}
                    aoCadastrar={(novo) => escolher({ novo })}
                />
            )}
            <InputError message={erro} />
        </div>
    );
}
