import { Form, Head } from '@inertiajs/react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import BotoesDoFormulario from '@/components/cadastros/botoes-do-formulario';
import Heading from '@/components/heading';
import CamposDoProduto from '@/components/loja/campos-do-produto';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ProdutoForm } from '@/schemas/loja/produto';
import { produtoSchema } from '@/schemas/loja/produto';
import type { ProdutoDaLojaData } from '@/types';

/** Criar ou editar um produto da Stally's Shop. */
export default function FormularioDeProduto({
    produto,
}: {
    produto: ProdutoDaLojaData | null;
}) {
    const validacao = useSchemaValidation(produtoSchema);
    const titulo = produto === null ? 'Novo produto' : 'Editar produto';

    return (
        <>
            <Head title={titulo} />

            <div className="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6 [&>header]:mb-0">
                <Heading
                    title={titulo}
                    description="Nome, preço e a comissão de quem vende no balcão."
                />

                <div className="bg-card rounded-xl border p-6 shadow-sm">
                    <Form<ProdutoForm>
                        {...(produto === null
                            ? LojaController.store.form()
                            : LojaController.update.form(produto.id))}
                        {...validacao}
                        noValidate
                        className="flex flex-col gap-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <CamposDoProduto
                                    produto={produto}
                                    erros={errors}
                                />
                                <div className="border-t pt-6">
                                    <BotoesDoFormulario
                                        enviando={processing}
                                        voltarPara={LojaController.index()}
                                    />
                                </div>
                            </>
                        )}
                    </Form>
                </div>
            </div>
        </>
    );
}

FormularioDeProduto.layout = {
    breadcrumbs: [{ title: 'Loja', href: LojaController.index() }],
};
