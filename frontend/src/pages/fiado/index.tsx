import { Head, usePage } from '@inertiajs/react';
import FiadoController from '@/actions/App/Http/Controllers/Fiado/FiadoController';
import FiadoEmAberto from '@/components/fiado/fiado-em-aberto';
import LancarFiado from '@/components/fiado/lancar-fiado';
import RecebidosDoMes from '@/components/fiado/recebidos-do-mes';
import InputError from '@/components/input-error';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { formatarCentavos } from '@/lib/formato';
import type { ClienteParaMarcarData, FiadosData } from '@/types';

/**
 * Inadimplentes: quem deve, do mais antigo ao mais novo, o total na rua, lançar e editar um débito e
 * o "Recebi" (com o caixa de hoje aberto).
 */
export default function Fiado({
    fiados,
    podeReceber,
    hoje,
    clientes,
}: {
    fiados: FiadosData;
    podeReceber: boolean;
    hoje: string;
    clientes?: ClienteParaMarcarData[];
}) {
    const { errors } = usePage<{ errors: Record<string, string> }>().props;

    return (
        <>
            <Head title="Inadimplentes" />

            <div className="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <h1 className="text-xl font-semibold">💸 Inadimplentes</h1>
                    <LancarFiado clientes={clientes} hoje={hoje} />
                </div>
                <div className="grid gap-4 sm:grid-cols-2">
                    <CartaoDeIndicador
                        rotulo="💸 Na rua"
                        tom={
                            fiados.totalEmAbertoCentavos > 0
                                ? 'saida'
                                : undefined
                        }
                        valor={formatarCentavos(fiados.totalEmAbertoCentavos)}
                        detalhe={`${fiados.clientesDevendo} ${fiados.clientesDevendo === 1 ? 'cliente deve' : 'clientes devem'}`}
                    />
                    <CartaoDeIndicador
                        rotulo="✅ Recebido no mês"
                        tom="entrada"
                        valor={formatarCentavos(
                            fiados.totalRecebidoNoMesCentavos,
                        )}
                        detalhe="Entrou no caixa do dia em que pagaram"
                    />
                </div>

                {!podeReceber && fiados.emAberto.length > 0 && (
                    <p className="rounded-lg border border-amber-500/50 bg-amber-50 px-4 py-3 text-sm dark:bg-amber-950/40">
                        Para dar baixa, abra o caixa de hoje: o dinheiro
                        recebido entra nele.
                    </p>
                )}
                <InputError message={errors.fiado} />

                {fiados.emAberto.length === 0 ? (
                    <p className="text-muted-foreground rounded-xl border border-dashed p-10 text-center text-sm">
                        Ninguém devendo. 🎉
                    </p>
                ) : (
                    <ul className="flex flex-col gap-3">
                        {fiados.emAberto.map((fiado) => (
                            <FiadoEmAberto
                                key={fiado.id}
                                fiado={fiado}
                                podeReceber={podeReceber}
                                hoje={hoje}
                            />
                        ))}
                    </ul>
                )}

                <RecebidosDoMes
                    recebidos={fiados.recebidosNoMes}
                    totalCentavos={fiados.totalRecebidoNoMesCentavos}
                />
            </div>
        </>
    );
}

Fiado.layout = {
    breadcrumbs: [{ title: 'Inadimplentes', href: FiadoController.index() }],
};
