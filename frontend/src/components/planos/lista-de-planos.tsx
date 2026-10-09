import { Search } from 'lucide-react';
import { useState } from 'react';
import CartaoDoPlano from '@/components/planos/cartao-do-plano';
import { Input } from '@/components/ui/input';
import type { ClienteDoPlanoData, OpcaoDeBarbeiroData } from '@/types';

function semAcento(texto: string): string {
    return texto
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase();
}

/** Busca pelo nome e a grade de cartões dos clientes do plano. */
export default function ListaDePlanos({
    planos,
    caixaId,
    barbeiros,
}: {
    planos: ClienteDoPlanoData[];
    caixaId: string | null;
    barbeiros: OpcaoDeBarbeiroData[];
}) {
    const [busca, setBusca] = useState('');
    const visiveis = planos.filter((plano) =>
        semAcento(plano.cliente).includes(semAcento(busca.trim())),
    );

    if (planos.length === 0) {
        return (
            <p className="text-muted-foreground rounded-xl border border-dashed p-10 text-center text-sm">
                Ninguém no plano ainda. Registre o primeiro cliente. 🎟️
            </p>
        );
    }

    return (
        <div className="flex flex-col gap-4">
            <div className="relative">
                <Search className="text-muted-foreground absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                <Input
                    value={busca}
                    onChange={(evento) => setBusca(evento.target.value)}
                    placeholder="Buscar cliente do plano"
                    aria-label="Buscar cliente do plano"
                    className="h-11 pl-9"
                />
            </div>
            <ul className="grid gap-4 md:grid-cols-2">
                {visiveis.map((plano) => (
                    <CartaoDoPlano
                        key={plano.id}
                        plano={plano}
                        caixaId={caixaId}
                        barbeiros={barbeiros}
                    />
                ))}
            </ul>
        </div>
    );
}
