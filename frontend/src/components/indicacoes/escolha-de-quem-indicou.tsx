import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { filtrarClientes } from '@/lib/busca';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteParaMarcarData } from '@/types';

/** Busca um cliente entre os cadastrados (nome ou telefone); clicar escolhe. Usado em indicações e inadimplentes. */
export default function EscolhaDeQuemIndicou({
    clientes,
    erro,
    rotulo = 'Quem indicou',
}: {
    clientes: ClienteParaMarcarData[] | undefined;
    erro?: string;
    rotulo?: string;
}) {
    const [termo, setTermo] = useState('');
    const [escolhido, setEscolhido] = useState<ClienteParaMarcarData | null>(
        null,
    );
    const achados =
        termo.trim() === ''
            ? []
            : filtrarClientes(clientes ?? [], termo).slice(0, 6);

    return (
        <div className="grid gap-2">
            <Label htmlFor="busca-indicador">{rotulo}</Label>
            <input
                type="hidden"
                name="cliente_id"
                value={escolhido?.id ?? ''}
            />
            {escolhido ? (
                <div className="flex items-center justify-between rounded-md border px-3 py-2 text-sm">
                    <span className="font-medium">{escolhido.nome}</span>
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={() => setEscolhido(null)}
                    >
                        Trocar
                    </Button>
                </div>
            ) : (
                <>
                    <Input
                        id="busca-indicador"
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
                    {achados.length > 0 && (
                        <ul className="divide-y rounded-md border text-sm">
                            {achados.map((cliente) => (
                                <li key={cliente.id}>
                                    <button
                                        type="button"
                                        onClick={() => setEscolhido(cliente)}
                                        className="hover:bg-accent flex w-full justify-between gap-2 px-3 py-2 text-left"
                                    >
                                        <span>{cliente.nome}</span>
                                        <span className="text-muted-foreground">
                                            {cliente.telefone
                                                ? formatarTelefone(
                                                      cliente.telefone,
                                                  )
                                                : ''}
                                        </span>
                                    </button>
                                </li>
                            ))}
                        </ul>
                    )}
                </>
            )}
            <InputError message={erro} />
        </div>
    );
}
