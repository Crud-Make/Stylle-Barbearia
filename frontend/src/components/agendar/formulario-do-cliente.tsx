import { Form } from '@inertiajs/react';
import { useState } from 'react';
import AgendarController from '@/actions/App/Http/Controllers/Agendar/AgendarController';
import CamposDoCliente from '@/components/agendar/campos-do-cliente';
import EscolhasEscondidas from '@/components/agendar/escolhas-escondidas';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import type { PedidoDeHorario } from '@/hooks/use-pedido-de-horario';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { agendarSchema } from '@/schemas/agendar/agendar';
import type { AgendarForm } from '@/schemas/agendar/agendar';

/** Nome e WhatsApp do cliente e o envio. A chave de idempotência nasce com o formulário. */
export default function FormularioDoCliente({
    pedido,
    resumo,
    botao,
}: {
    pedido: PedidoDeHorario;
    resumo: string;
    /** "Confirmar agendamento", ou "Pagar R$ 45,00 no Pix" quando o link cobra. */
    botao: string;
}) {
    const [chave] = useState(() => crypto.randomUUID());
    const validacao = useSchemaValidation(agendarSchema);

    return (
        <Form<AgendarForm>
            {...AgendarController.store.form()}
            {...validacao}
            options={{ preserveScroll: true }}
            className="flex flex-col gap-4"
        >
            {({ processing, errors }) => (
                <>
                    <EscolhasEscondidas pedido={pedido} chave={chave} />
                    <CamposDoCliente errors={errors} />
                    <InputError
                        message={
                            errors.hora ??
                            errors.profissional_id ??
                            errors.servicos ??
                            errors.data ??
                            errors.chave_idempotencia
                        }
                    />
                    <Button
                        size="lg"
                        className="h-12 text-base"
                        disabled={processing}
                    >
                        {processing && <Spinner />}
                        {botao}
                    </Button>
                    <p className="text-muted-foreground text-center text-sm">
                        {resumo}
                    </p>
                </>
            )}
        </Form>
    );
}
