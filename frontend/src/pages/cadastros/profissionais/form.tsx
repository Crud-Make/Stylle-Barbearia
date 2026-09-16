import { Form } from '@inertiajs/react';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import BotoesDoFormulario from '@/components/cadastros/botoes-do-formulario';
import CamposDoProfissional from '@/components/cadastros/campos-do-profissional';
import ComissaoDoProfissional from '@/components/cadastros/comissao-do-profissional';
import JornadaDoProfissional from '@/components/cadastros/jornada-do-profissional';
import PaginaDeFormulario from '@/components/cadastros/pagina-de-formulario';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { profissionalSchema } from '@/schemas/cadastros/profissional';
import type { DiaDeJornadaData, ProfissionalData } from '@/types';

export default function FormularioDeProfissional({
    profissional,
    jornada,
}: {
    profissional: ProfissionalData | null;
    jornada: DiaDeJornadaData[] | null;
}) {
    const validacao = useSchemaValidation(profissionalSchema);

    return (
        <PaginaDeFormulario
            titulo={
                profissional === null
                    ? 'Novo profissional'
                    : 'Editar profissional'
            }
        >
            <Form
                {...(profissional === null
                    ? ProfissionalController.store.form()
                    : ProfissionalController.update.form(profissional.id))}
                {...validacao}
                noValidate
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => {
                    const erros = errors as Record<string, string | undefined>;

                    return (
                        <>
                            <CamposDoProfissional
                                profissional={profissional}
                                erros={erros}
                            />
                            <ComissaoDoProfissional
                                comissao={profissional?.comissao ?? null}
                                erros={erros}
                            />
                            <BotoesDoFormulario
                                enviando={processing}
                                voltarPara={ProfissionalController.index()}
                            />
                        </>
                    );
                }}
            </Form>

            {profissional !== null && jornada !== null && (
                <JornadaDoProfissional
                    profissionalId={profissional.id}
                    salva={jornada}
                />
            )}
        </PaginaDeFormulario>
    );
}

FormularioDeProfissional.layout = {
    breadcrumbs: [{ title: 'Equipe', href: ProfissionalController.index() }],
};
