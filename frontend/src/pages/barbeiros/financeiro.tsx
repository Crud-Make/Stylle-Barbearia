import { Head } from '@inertiajs/react';
import AcertoController from '@/actions/App/Http/Controllers/Barbeiros/AcertoController';
import AcertoDosBarbeiros from '@/components/financeiro/acerto-dos-barbeiros';
import Heading from '@/components/heading';
import SeletorDeMes from '@/components/seletor-de-mes';
import type { AcertoDoBarbeiroData } from '@/types';

/** Aba Financeiro dos Barbeiros: o acerto do mês (cada um vê o próprio; o dono vê todos). */
export default function FinanceiroDosBarbeiros({
    mes,
    acertos,
}: {
    mes: string;
    acertos: AcertoDoBarbeiroData[];
}) {
    return (
        <>
            <Head title="💰 Financeiro" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
                    <Heading
                        title="💰 Financeiro"
                        description="Quanto cada barbeiro recebe no mês: comissão, caixinha, vales e salário."
                    />
                    <SeletorDeMes
                        mes={mes}
                        url={(outro) =>
                            AcertoController.index.url({
                                query: { mes: outro },
                            })
                        }
                    />
                </div>

                <AcertoDosBarbeiros acertos={acertos} />
            </div>
        </>
    );
}
