import { Form } from '@inertiajs/react';
import RecebimentoDeFiadoController from '@/actions/App/Http/Controllers/Fiado/RecebimentoDeFiadoController';
import { Button } from '@/components/ui/button';
import { emojiDaForma } from '@/lib/emojis';
import { formasQueEntramNoCaixa, nomesDeFormaPagamento } from '@/lib/formato';

/** "Recebi" do fiado: um botão por forma; o valor entra no caixa de hoje na forma tocada. */
export default function ReceberFiado({ id }: { id: string }) {
    return (
        <div className="flex flex-wrap items-center gap-2">
            <span className="text-muted-foreground text-sm">Recebi em:</span>
            {formasQueEntramNoCaixa.map((forma) => (
                <Form
                    key={forma}
                    {...RecebimentoDeFiadoController.store.form(id)}
                    options={{ preserveScroll: true }}
                >
                    {({ processing }) => (
                        <>
                            <input
                                type="hidden"
                                name="forma_pagamento"
                                value={forma}
                            />
                            <Button
                                size="sm"
                                variant="outline"
                                disabled={processing}
                            >
                                {emojiDaForma[forma]}{' '}
                                {nomesDeFormaPagamento[forma]}
                            </Button>
                        </>
                    )}
                </Form>
            ))}
        </div>
    );
}
