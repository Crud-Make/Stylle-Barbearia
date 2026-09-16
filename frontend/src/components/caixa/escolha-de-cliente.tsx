import { Search, UserRound, X } from 'lucide-react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatarTelefone } from '@/lib/formato';
import { normalizarBusca } from '@/lib/reais-digitados';
import type { OpcaoDeClienteData } from '@/types';

const LIMITE = 5;

function combina(cliente: OpcaoDeClienteData, termo: string): boolean {
    const digitos = termo.replace(/\D/g, '');

    return (
        normalizarBusca(cliente.nome).includes(normalizarBusca(termo)) ||
        (digitos !== '' && (cliente.telefone ?? '').includes(digitos))
    );
}

function ClientesAchados({
    achados,
    aoEscolher,
}: {
    achados: OpcaoDeClienteData[];
    aoEscolher: (cliente: OpcaoDeClienteData) => void;
}) {
    return (
        <ul className="divide-y rounded-md border">
            {achados.length === 0 && (
                <li className="text-muted-foreground px-3 py-2 text-sm">
                    Nenhum cliente encontrado. O atendimento fica sem cadastro.
                </li>
            )}
            {achados.map((c) => (
                <li key={c.id}>
                    <button
                        type="button"
                        onClick={() => aoEscolher(c)}
                        className="hover:bg-accent flex w-full items-center justify-between gap-3 px-3 py-2.5 text-left text-sm"
                    >
                        <span className="truncate font-medium">{c.nome}</span>
                        {c.telefone !== null && (
                            <span className="text-muted-foreground shrink-0 tabular-nums">
                                {formatarTelefone(c.telefone)}
                            </span>
                        )}
                    </button>
                </li>
            ))}
        </ul>
    );
}

/** Cliente opcional: busca por nome ou telefone entre os cadastrados; sem escolha, "Sem cadastro". */
export default function EscolhaDeCliente({
    clientes,
    erro,
}: {
    clientes: OpcaoDeClienteData[];
    erro?: string;
}) {
    const [busca, setBusca] = useState('');
    const [cliente, setCliente] = useState<OpcaoDeClienteData | null>(null);
    const termo = busca.trim();
    const achados =
        termo === ''
            ? []
            : clientes.filter((c) => combina(c, termo)).slice(0, LIMITE);

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca_cliente">Cliente (opcional)</Label>
            <input type="hidden" name="cliente_id" value={cliente?.id ?? ''} />
            {cliente !== null ? (
                <div className="bg-muted/50 flex h-11 items-center gap-2 rounded-md border px-3">
                    <UserRound className="text-muted-foreground size-4" />
                    <span className="flex-1 truncate font-medium">
                        {cliente.nome}
                    </span>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        onClick={() => setCliente(null)}
                        aria-label="Trocar cliente"
                    >
                        <X />
                    </Button>
                </div>
            ) : (
                <div className="relative">
                    <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                    <Input
                        id="busca_cliente"
                        value={busca}
                        onChange={(e) => setBusca(e.target.value)}
                        onKeyDown={(e) => {
                            if (e.key !== 'Enter') {
                                return;
                            }

                            e.preventDefault();

                            if (achados.length === 1) {
                                setCliente(achados[0]);
                                setBusca('');
                            }
                        }}
                        placeholder="Sem cadastro — busque por nome ou telefone"
                        autoComplete="off"
                        className="h-11 pl-9 text-base"
                    />
                </div>
            )}
            {cliente === null && termo !== '' && (
                <ClientesAchados
                    achados={achados}
                    aoEscolher={(c) => {
                        setCliente(c);
                        setBusca('');
                    }}
                />
            )}
            <InputError message={erro} />
        </div>
    );
}
