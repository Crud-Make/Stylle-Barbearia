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
            <p className="rounded-[22px] border border-dashed border-[#3A3426] p-10 text-center text-sm text-[#A8A08D]">
                Ninguém no plano ainda. Registre o primeiro cliente. 🎟️
            </p>
        );
    }

    return (
        <section className="flex flex-col gap-4">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <h2 className="font-display text-[22px] font-semibold tracking-wide">
                    Clientes do plano
                </h2>
                <div className="relative w-full sm:w-96">
                    <Search className="absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#A8A08D]" />
                    <Input
                        value={busca}
                        onChange={(evento) => setBusca(evento.target.value)}
                        placeholder="Buscar cliente do plano"
                        aria-label="Buscar cliente do plano"
                        className="h-12 rounded-full border-[#2A2519] bg-[#15130F] pl-11 text-[#F3EEE2] placeholder:text-[#7D7564]"
                    />
                </div>
            </div>
            <ul className="grid gap-4 lg:grid-cols-2">
                {visiveis.map((plano) => (
                    <CartaoDoPlano
                        key={plano.id}
                        plano={plano}
                        caixaId={caixaId}
                        barbeiros={barbeiros}
                    />
                ))}
            </ul>
        </section>
    );
}
