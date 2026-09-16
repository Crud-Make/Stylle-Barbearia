import { Form, Head, Link } from '@inertiajs/react';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import Campo from '@/components/cadastros/campo';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { nomesDeCategoria } from '@/lib/formato';
import type { ServicoForm } from '@/schemas/cadastros/servico';
import {
    categoriasDeServico,
    servicoSchema,
} from '@/schemas/cadastros/servico';
import type { ServicoData } from '@/types';

export default function FormularioDeServico({
    servico,
}: {
    servico: ServicoData | null;
}) {
    const validacao = useSchemaValidation(servicoSchema);
    const titulo = servico === null ? 'Novo serviço' : 'Editar serviço';

    return (
        <>
            <Head title={titulo} />

            <div className="flex max-w-xl flex-col gap-6 p-4 [&>header]:mb-0">
                <Heading
                    title={titulo}
                    description="O preço é o de tabela: no fechamento do atendimento ele pode ter desconto."
                />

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
                            <Campo id="nome" rotulo="Nome" erro={errors.nome}>
                                <Input
                                    id="nome"
                                    name="nome"
                                    defaultValue={servico?.nome}
                                    required
                                    autoFocus
                                />
                            </Campo>

                            <Campo
                                id="categoria"
                                rotulo="Categoria"
                                erro={errors.categoria}
                            >
                                <Select
                                    name="categoria"
                                    defaultValue={servico?.categoria ?? 'comum'}
                                >
                                    <SelectTrigger
                                        id="categoria"
                                        className="w-full"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {categoriasDeServico.map(
                                            (categoria) => (
                                                <SelectItem
                                                    key={categoria}
                                                    value={categoria}
                                                >
                                                    {
                                                        nomesDeCategoria[
                                                            categoria
                                                        ]
                                                    }
                                                </SelectItem>
                                            ),
                                        )}
                                    </SelectContent>
                                </Select>
                            </Campo>

                            <div className="grid gap-6 sm:grid-cols-2">
                                <Campo
                                    id="preco"
                                    rotulo="Preço (R$)"
                                    erro={errors.preco}
                                >
                                    <Input
                                        id="preco"
                                        name="preco"
                                        type="number"
                                        inputMode="decimal"
                                        min={0}
                                        step="0.01"
                                        defaultValue={servico?.preco}
                                        required
                                    />
                                </Campo>

                                <Campo
                                    id="duracao_min"
                                    rotulo="Duração (minutos)"
                                    erro={errors.duracao_min}
                                >
                                    <Input
                                        id="duracao_min"
                                        name="duracao_min"
                                        type="number"
                                        inputMode="numeric"
                                        min={1}
                                        step={1}
                                        defaultValue={servico?.duracao_min}
                                        required
                                    />
                                </Campo>
                            </div>

                            <div className="flex items-center gap-3">
                                <Checkbox
                                    id="ativo"
                                    name="ativo"
                                    defaultChecked={servico?.ativo ?? true}
                                />
                                <Label htmlFor="ativo">
                                    Ativo (aparece para lançar atendimentos)
                                </Label>
                            </div>

                            <div className="flex items-center gap-3">
                                <Button disabled={processing}>Salvar</Button>
                                <Button variant="ghost" asChild>
                                    <Link href={ServicoController.index()}>
                                        Cancelar
                                    </Link>
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

FormularioDeServico.layout = {
    breadcrumbs: [{ title: 'Serviços', href: ServicoController.index() }],
};
