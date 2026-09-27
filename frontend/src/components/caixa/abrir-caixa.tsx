import { Form } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import DepoisDeAbrir from '@/components/caixa/depois-de-abrir';
import FundoDeTroco from '@/components/caixa/fundo-de-troco';
import { Button } from '@/components/ui/button';
import { saudacao } from '@/lib/abertura-do-caixa';
import { formatarDiaMes } from '@/lib/datas';
import { formatarDataPorExtenso } from '@/lib/formato';

/** Caixa do dia ainda não aberto: quem opera informa o fundo de troco e abre (num dia passado, o dono). */
export default function AbrirCaixa({
    podeOperar,
    data,
    ehHoje,
}: {
    podeOperar: boolean;
    data: string;
    ehHoje: boolean;
}) {
    const titulo = ehHoje
        ? 'Bora abrir o caixa?'
        : `Abrir o caixa de ${formatarDiaMes(data)}`;

    return (
        <section className="mx-auto flex w-full max-w-xl flex-col gap-6 rounded-2xl border bg-gradient-to-br from-amber-500/10 via-transparent to-emerald-500/10 p-6 shadow-sm md:p-8">
            <div className="flex items-center gap-4">
                <div
                    className="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-amber-500/15 text-3xl"
                    aria-hidden
                >
                    💈
                </div>
                <div className="flex flex-col">
                    <span className="text-muted-foreground text-sm">
                        {ehHoje
                            ? `${saudacao(new Date().getHours())}! ${formatarDataPorExtenso(data)}`
                            : formatarDataPorExtenso(data)}
                    </span>
                    <h2 className="text-2xl font-semibold tracking-tight">
                        {titulo}
                    </h2>
                </div>
            </div>

            {podeOperar ? (
                <Form
                    {...CaixaController.store.form()}
                    noValidate
                    className="flex flex-col gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            {!ehHoje && (
                                <input type="hidden" name="data" value={data} />
                            )}
                            <FundoDeTroco erro={errors.valor_abertura} />
                            <Button
                                size="lg"
                                className="h-12 w-full text-base"
                                disabled={processing}
                            >
                                🔓 Abrir o caixa
                            </Button>
                        </>
                    )}
                </Form>
            ) : (
                <p className="bg-background/60 rounded-lg border px-4 py-3 text-sm">
                    🔒 A atendente ou o dono abre o caixa no começo do dia.
                </p>
            )}

            <DepoisDeAbrir />
        </section>
    );
}
