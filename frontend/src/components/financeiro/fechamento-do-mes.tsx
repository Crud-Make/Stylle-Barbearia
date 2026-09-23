import { Form } from '@inertiajs/react';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import Campo from '@/components/cadastros/campo';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { formatarMes, somarMeses } from '@/lib/datas';
import { formatarCentavos } from '@/lib/formato';
import type { FechamentoDoMesData, FinanceiroDoMesData } from '@/types';

/** O mês já fechado: quem fechou, quando e o que ficou gravado. */
function MesFechado({ fechamento }: { fechamento: FechamentoDoMesData }) {
    return (
        <div className="flex flex-col gap-1 text-sm">
            <p>
                Fechado por <strong>{fechamento.fechadoPor}</strong> em{' '}
                {fechamento.fechadoEm}.
            </p>
            <p className="text-muted-foreground">
                Gravado: {formatarCentavos(fechamento.entradasCentavos)} de
                entradas e {formatarCentavos(fechamento.lucroCentavos)} de
                lucro.
            </p>
            {fechamento.observacao && (
                <p className="text-muted-foreground">
                    “{fechamento.observacao}”
                </p>
            )}
        </div>
    );
}

/** Grava os totais do mês que terminou, com uma observação opcional. */
function FecharMes({ mes }: { mes: string }) {
    return (
        <Form
            {...FinanceiroController.store.form()}
            options={{ preserveScroll: true }}
            className="flex flex-col gap-4"
        >
            {({ processing, errors }) => (
                <>
                    <input type="hidden" name="mes" value={mes} />
                    <Campo
                        id="observacao_do_mes"
                        rotulo="Observação (opcional)"
                        erro={errors.observacao}
                    >
                        <textarea
                            id="observacao_do_mes"
                            name="observacao"
                            rows={2}
                            maxLength={1000}
                            className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
                        />
                    </Campo>
                    <InputError message={errors.mes} />
                    <div>
                        <Button disabled={processing}>
                            Fechar {formatarMes(mes).toLowerCase()}
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}

/**
 * Fechamento do mês: fechado, mostra o que foi gravado; terminado, pode fechar; em andamento,
 * diz quando fecha. Dias com caixa ainda aberto aparecem como aviso, sem impedir.
 */
export default function FechamentoDoMes({
    financeiro,
}: {
    financeiro: FinanceiroDoMesData;
}) {
    const abertos = financeiro.diasComCaixaAberto;

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <h3 className="font-semibold">🔒 Fechamento do mês</h3>
            {abertos.length > 0 && (
                <p className="rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
                    ⚠️ Caixa sem fechar em{' '}
                    {abertos
                        .map((dia) => `${dia.slice(8, 10)}/${dia.slice(5, 7)}`)
                        .join(', ')}
                    .
                </p>
            )}
            {financeiro.fechamento && (
                <MesFechado fechamento={financeiro.fechamento} />
            )}
            {financeiro.podeFechar && <FecharMes mes={financeiro.mes} />}
            {!financeiro.fechamento && !financeiro.podeFechar && (
                <p className="text-muted-foreground text-sm">
                    O mês está em andamento. Ele fecha a partir do dia 1 de{' '}
                    {formatarMes(somarMeses(financeiro.mes, 1)).toLowerCase()}.
                </p>
            )}
        </div>
    );
}
