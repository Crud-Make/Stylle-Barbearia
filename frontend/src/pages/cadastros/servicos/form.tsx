import { Form, Head } from '@inertiajs/react';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import BotoesDoFormulario from '@/components/cadastros/botoes-do-formulario';
import CamposDoServico from '@/components/cadastros/campos-do-servico';
import Heading from '@/components/heading';
import PreviaDoServico from '@/components/servicos/previa-do-servico';
import { usePreviaDoServico } from '@/hooks/use-previa-do-servico';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ServicoForm } from '@/schemas/cadastros/servico';
import { servicoSchema } from '@/schemas/cadastros/servico';
import type { ServicoData } from '@/types';

/** Criar ou editar um serviço, com a prévia do cartão ao lado no desktop. */
export default function FormularioDeServico({
    servico,
}: {
    servico: ServicoData | null;
}) {
    const validacao = useSchemaValidation(servicoSchema);
    const { previa, aoMudar } = usePreviaDoServico(servico);
    const titulo = servico === null ? 'Novo serviço' : 'Editar serviço';

    return (
        <>
            <Head title={titulo} />

            <div className="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6 [&>header]:mb-0">
                <Heading
                    title={titulo}
                    description="Nome, categoria, preço de tabela e duração do serviço."
                />

                <div className="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                    <div
                        className="bg-card rounded-xl border p-6 shadow-sm"
                        onChange={aoMudar}
                    >
                        <Form<ServicoForm>
                            {...(servico === null
                                ? ServicoController.store.form()
                                : ServicoController.update.form(servico.id))}
                            {...validacao}
                            noValidate
                            className="flex flex-col gap-6"
                        >
                            {({ processing, errors }) => (
                                <>
                                    <CamposDoServico
                                        servico={servico}
                                        erros={errors}
                                    />
                                    <div className="border-t pt-6">
                                        <BotoesDoFormulario
                                            enviando={processing}
                                            voltarPara={ServicoController.index()}
                                        />
                                    </div>
                                </>
                            )}
                        </Form>
                    </div>

                    <PreviaDoServico previa={previa} />
                </div>
            </div>
        </>
    );
}

FormularioDeServico.layout = {
    breadcrumbs: [{ title: 'Serviços', href: ServicoController.index() }],
};
