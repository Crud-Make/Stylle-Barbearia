import { Form } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import Campo from '@/components/cadastros/campo';
import CampoDeDinheiro from '@/components/caixa/campo-de-dinheiro';
import { Button } from '@/components/ui/button';
import { contagem } from '@/lib/ranking';

/** Fechamento: conta o dinheiro da gaveta e registra, com as bebidas vendidas no dia. O sistema mostra se sobrou ou faltou. */
export default function FecharCaixa({
    caixaId,
    bebidasVendidas,
}: {
    caixaId: string;
    bebidasVendidas: number;
}) {
    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <div className="flex flex-col gap-1">
                <h3 className="font-semibold">🔒 Fechar o caixa</h3>
                <p className="text-muted-foreground text-sm">
                    Conte o dinheiro da gaveta, sem Pix e sem cartão.
                </p>
                <p className="text-sm">
                    🥤{' '}
                    {contagem(
                        bebidasVendidas,
                        'bebida vendida',
                        'bebidas vendidas',
                    )}{' '}
                    hoje
                </p>
            </div>
            <Form
                {...CaixaController.update.form(caixaId)}
                noValidate
                className="flex flex-col gap-4"
            >
                {({ processing, errors }) => (
                    <>
                        <CampoDeDinheiro
                            id="valor_contado"
                            rotulo="Dinheiro contado"
                            erro={errors.valor_contado}
                        />
                        <Campo
                            id="observacao"
                            rotulo="Observação (opcional)"
                            erro={errors.observacao}
                        >
                            <textarea
                                id="observacao"
                                name="observacao"
                                rows={2}
                                className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
                            />
                        </Campo>
                        <div>
                            <Button disabled={processing}>Fechar caixa</Button>
                        </div>
                    </>
                )}
            </Form>
        </div>
    );
}
