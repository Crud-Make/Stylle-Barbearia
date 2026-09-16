import { Form } from '@inertiajs/react';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import BotoesDoFormulario from '@/components/cadastros/botoes-do-formulario';
import CamposDoServico from '@/components/cadastros/campos-do-servico';
import PaginaDeFormulario from '@/components/cadastros/pagina-de-formulario';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ServicoForm } from '@/schemas/cadastros/servico';
import { servicoSchema } from '@/schemas/cadastros/servico';
import type { ServicoData } from '@/types';

export default function FormularioDeServico({
    servico,
}: {
    servico: ServicoData | null;
}) {
    const validacao = useSchemaValidation(servicoSchema);

    return (
        <PaginaDeFormulario
            titulo={servico === null ? 'Novo serviço' : 'Editar serviço'}
            descricao="O preço é o de tabela: no fechamento do atendimento ele pode ter desconto."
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
                        <CamposDoServico servico={servico} erros={errors} />
                        <BotoesDoFormulario
                            enviando={processing}
                            voltarPara={ServicoController.index()}
                        />
                    </>
                )}
            </Form>
        </PaginaDeFormulario>
    );
}

FormularioDeServico.layout = {
    breadcrumbs: [{ title: 'Serviços', href: ServicoController.index() }],
};
