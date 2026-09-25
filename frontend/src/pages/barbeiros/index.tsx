import { Head } from '@inertiajs/react';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import CartaoDoBarbeiroNoMes from '@/components/barbeiros/cartao-do-barbeiro-no-mes';
import CortesPorBarbeiro from '@/components/barbeiros/cortes-por-barbeiro';
import Heading from '@/components/heading';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import SeletorDeMes from '@/components/seletor-de-mes';
import { formatarCentavos } from '@/lib/formato';
import type { BarbeiroDoMesData } from '@/types';

/** Barbeiros no mês: total de cortes, cortes de cada um (e o faturado, para quem pode ver) e um cartão por barbeiro. */
export default function Barbeiros({
    mes,
    barbeiros,
}: {
    mes: string;
    barbeiros: BarbeiroDoMesData[];
}) {
    const cortes = barbeiros.reduce((total, b) => total + b.cortes, 0);
    const valores = barbeiros.flatMap((b) =>
        b.faturadoCentavos === null ? [] : [b.faturadoCentavos],
    );
    const todosOsValores = valores.length === barbeiros.length;

    return (
        <>
            <Head title="📊 Barbeiros" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
                    <Heading
                        title="📊 Barbeiros"
                        description="Cortes fechados no caixa por barbeiro. Toque num barbeiro para ver os clientes."
                    />
                    <SeletorDeMes
                        mes={mes}
                        url={(outro) =>
                            BarbeiroController.index.url({
                                query: { mes: outro },
                            })
                        }
                    />
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <CartaoDeIndicador
                        rotulo="✂️ Cortes no mês"
                        valor={cortes}
                        detalhe="Todos os barbeiros"
                        destaque
                    />
                    {barbeiros.length > 0 && (
                        <CortesPorBarbeiro barbeiros={barbeiros} />
                    )}
                    {todosOsValores && barbeiros.length > 0 && (
                        <CartaoDeIndicador
                            rotulo="💰 Faturado no mês"
                            valor={formatarCentavos(
                                valores.reduce((a, b) => a + b, 0),
                            )}
                            detalhe="Serviços, sem a caixinha"
                            destaque
                        />
                    )}
                </div>

                {barbeiros.length === 0 ? (
                    <div className="text-muted-foreground rounded-xl border border-dashed p-8 text-center text-sm">
                        Nenhum barbeiro atendendo. Cadastre em Equipe.
                    </div>
                ) : (
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {barbeiros.map((barbeiro) => (
                            <CartaoDoBarbeiroNoMes
                                key={barbeiro.id}
                                barbeiro={barbeiro}
                                mes={mes}
                            />
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}

Barbeiros.layout = {
    breadcrumbs: [{ title: 'Barbeiros', href: BarbeiroController.index() }],
};
