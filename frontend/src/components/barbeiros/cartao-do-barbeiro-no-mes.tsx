import { Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { corDeEntrada } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { BarbeiroDoMesData } from '@/types';

function Numero({ valor, rotulo }: { valor: string | number; rotulo: string }) {
    return (
        <div className="flex flex-col">
            <span className="text-2xl font-semibold tracking-tight tabular-nums">
                {valor}
            </span>
            <span className="text-muted-foreground text-xs">{rotulo}</span>
        </div>
    );
}

/** Um barbeiro no mês: cortes, clientes, faturado e a agenda; clicar abre a tela dele. */
export default function CartaoDoBarbeiroNoMes({
    barbeiro,
    mes,
}: {
    barbeiro: BarbeiroDoMesData;
    mes: string;
}) {
    return (
        <Link
            href={BarbeiroController.show(barbeiro.id, { query: { mes } })}
            className="bg-card hover:border-foreground/30 flex flex-col gap-4 rounded-xl border p-5 shadow-sm transition-colors"
        >
            <div className="flex items-center justify-between gap-3">
                <div className="flex min-w-0 items-center gap-3">
                    <FotoDoProfissional
                        nome={barbeiro.nome}
                        fotoUrl={barbeiro.fotoUrl}
                        className="size-10"
                        classeDasIniciais="text-sm font-semibold"
                    />
                    <span className="truncate font-semibold">
                        {barbeiro.nome}
                    </span>
                </div>
                <ChevronRight className="text-muted-foreground size-4 shrink-0" />
            </div>
            <div className="grid grid-cols-3 gap-2">
                <Numero valor={barbeiro.cortes} rotulo="✂️ cortes" />
                <Numero valor={barbeiro.clientes} rotulo="👥 clientes" />
                {barbeiro.faturadoCentavos !== null && (
                    <div
                        className={cn(
                            barbeiro.faturadoCentavos > 0 && corDeEntrada,
                            'rounded-md',
                        )}
                    >
                        <Numero
                            valor={formatarCentavos(barbeiro.faturadoCentavos)}
                            rotulo="💰 faturado"
                        />
                    </div>
                )}
            </div>
            <p className="text-muted-foreground border-t pt-3 text-sm">
                🗓️ {barbeiro.agenda.marcados} marcados · ✅{' '}
                {barbeiro.agenda.atendidos} atendidos · ❌{' '}
                {barbeiro.agenda.faltas}{' '}
                {barbeiro.agenda.faltas === 1 ? 'falta' : 'faltas'}
            </p>
        </Link>
    );
}
