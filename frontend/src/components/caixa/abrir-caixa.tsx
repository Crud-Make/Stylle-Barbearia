import { Form } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import CampoDeDinheiro from '@/components/caixa/campo-de-dinheiro';
import { Button } from '@/components/ui/button';
import { formatarDiaMes } from '@/lib/datas';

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
    const dia = ehHoje ? 'de hoje' : `de ${formatarDiaMes(data)}`;

    return (
        <div className="bg-card mx-auto flex w-full max-w-xl flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <div className="flex flex-col gap-1">
                <h3 className="font-semibold">
                    🔓 O caixa {dia} ainda não foi aberto
                </h3>
                <p className="text-muted-foreground text-sm">
                    {podeOperar
                        ? 'Conte o dinheiro da gaveta e informe o fundo de troco para começar o dia.'
                        : 'A atendente ou o dono abre o caixa no começo do dia.'}
                </p>
            </div>

            <p className="bg-muted text-muted-foreground rounded-md px-3 py-2 text-sm">
                Depois de abrir aparecem no topo:{' '}
                <strong className="text-foreground">
                    Registrar atendimento
                </strong>{' '}
                e <strong className="text-foreground">Registrar saída</strong>.
            </p>

            {podeOperar && (
                <Form
                    {...CaixaController.store.form()}
                    noValidate
                    className="flex flex-col gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            {!ehHoje && (
                                <input type="hidden" name="data" value={data} />
                            )}
                            <CampoDeDinheiro
                                id="valor_abertura"
                                rotulo="Fundo de troco"
                                dica="Dinheiro que já está na gaveta. Pode ser zero."
                                erro={errors.valor_abertura}
                            />
                            <div>
                                <Button disabled={processing}>
                                    Abrir caixa {ehHoje ? '' : dia}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            )}
        </div>
    );
}
