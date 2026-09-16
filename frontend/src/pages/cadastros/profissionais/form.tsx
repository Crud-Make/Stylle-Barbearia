import { Form, Head, Link } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import { useState } from 'react';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import Campo from '@/components/cadastros/campo';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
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
import { nomesDePapel, nomesDePeriodo } from '@/lib/formato';
import {
    papeis,
    periodos,
    profissionalSchema,
} from '@/schemas/cadastros/profissional';
import type { ProfissionalData } from '@/types';

type Faixa = { chave: number; a_partir_de: string; percentual: string };

let proximaChave = 0;

function novaFaixa(a_partir_de = '', percentual = ''): Faixa {
    proximaChave += 1;

    return { chave: proximaChave, a_partir_de, percentual };
}

export default function FormularioDeProfissional({
    profissional,
}: {
    profissional: ProfissionalData | null;
}) {
    const validacao = useSchemaValidation(profissionalSchema);
    const titulo =
        profissional === null ? 'Novo profissional' : 'Editar profissional';

    const [recebeComissao, setRecebeComissao] = useState(
        profissional?.comissao != null,
    );
    const [faixas, setFaixas] = useState<Faixa[]>(() =>
        profissional?.comissao == null
            ? [novaFaixa('0')]
            : profissional.comissao.faixas.map((faixa) =>
                  novaFaixa(String(faixa.a_partir_de), faixa.percentual),
              ),
    );

    return (
        <>
            <Head title={titulo} />

            <div className="flex max-w-xl flex-col gap-6 p-4 [&>header]:mb-0">
                <Heading title={titulo} />

                <Form
                    {...(profissional === null
                        ? ProfissionalController.store.form()
                        : ProfissionalController.update.form(profissional.id))}
                    {...validacao}
                    noValidate
                    className="flex flex-col gap-6"
                >
                    {({ processing, errors }) => {
                        const erros = errors as Record<
                            string,
                            string | undefined
                        >;

                        return (
                            <>
                                <Campo
                                    id="nome"
                                    rotulo="Nome"
                                    erro={erros.nome}
                                >
                                    <Input
                                        id="nome"
                                        name="nome"
                                        defaultValue={profissional?.nome}
                                        required
                                        autoFocus
                                    />
                                </Campo>

                                <div className="grid gap-6 sm:grid-cols-2">
                                    <Campo
                                        id="papel"
                                        rotulo="Papel"
                                        erro={erros.papel}
                                    >
                                        <Select
                                            name="papel"
                                            defaultValue={
                                                profissional?.papel ??
                                                'barbeiro'
                                            }
                                        >
                                            <SelectTrigger
                                                id="papel"
                                                className="w-full"
                                            >
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {papeis.map((papel) => (
                                                    <SelectItem
                                                        key={papel}
                                                        value={papel}
                                                    >
                                                        {nomesDePapel[papel]}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </Campo>

                                    <Campo
                                        id="nivel"
                                        rotulo="Nível (opcional)"
                                        dica="De 1 a 3, para barbeiros."
                                        erro={erros.nivel}
                                    >
                                        <Input
                                            id="nivel"
                                            name="nivel"
                                            type="number"
                                            inputMode="numeric"
                                            min={1}
                                            max={3}
                                            step={1}
                                            defaultValue={
                                                profissional?.nivel ?? ''
                                            }
                                        />
                                    </Campo>
                                </div>

                                <div className="flex flex-col gap-3">
                                    <div className="flex items-center gap-3">
                                        <Checkbox
                                            id="faz_atendimento"
                                            name="faz_atendimento"
                                            defaultChecked={
                                                profissional?.faz_atendimento ??
                                                true
                                            }
                                        />
                                        <Label htmlFor="faz_atendimento">
                                            Faz atendimentos
                                        </Label>
                                    </div>
                                    <div className="flex items-center gap-3">
                                        <Checkbox
                                            id="ativo"
                                            name="ativo"
                                            defaultChecked={
                                                profissional?.ativo ?? true
                                            }
                                        />
                                        <Label htmlFor="ativo">
                                            Ativo na equipe
                                        </Label>
                                    </div>
                                </div>

                                <fieldset className="flex flex-col gap-4 rounded-xl border p-4">
                                    <div className="flex items-center gap-3">
                                        <Checkbox
                                            id="recebe_comissao"
                                            name="recebe_comissao"
                                            checked={recebeComissao}
                                            onCheckedChange={(marcado) =>
                                                setRecebeComissao(
                                                    marcado === true,
                                                )
                                            }
                                        />
                                        <Label htmlFor="recebe_comissao">
                                            Recebe comissão sobre serviços
                                        </Label>
                                    </div>

                                    {recebeComissao && (
                                        <>
                                            <Campo
                                                id="periodo"
                                                rotulo="Apuração"
                                                dica="Os atendimentos são contados por semana ou por mês para achar a faixa."
                                                erro={erros.periodo}
                                            >
                                                <Select
                                                    name="periodo"
                                                    defaultValue={
                                                        profissional?.comissao
                                                            ?.periodo ??
                                                        'semanal'
                                                    }
                                                >
                                                    <SelectTrigger
                                                        id="periodo"
                                                        className="w-full"
                                                    >
                                                        <SelectValue />
                                                    </SelectTrigger>
                                                    <SelectContent>
                                                        {periodos.map(
                                                            (periodo) => (
                                                                <SelectItem
                                                                    key={
                                                                        periodo
                                                                    }
                                                                    value={
                                                                        periodo
                                                                    }
                                                                >
                                                                    {
                                                                        nomesDePeriodo[
                                                                            periodo
                                                                        ]
                                                                    }
                                                                </SelectItem>
                                                            ),
                                                        )}
                                                    </SelectContent>
                                                </Select>
                                            </Campo>

                                            <div className="flex flex-col gap-3">
                                                <div>
                                                    <p className="text-sm font-medium">
                                                        Faixas
                                                    </p>
                                                    <p className="text-muted-foreground text-xs">
                                                        Comissão fixa é uma
                                                        faixa só, a partir de 0.
                                                        Na escalonada, vale a
                                                        faixa mais alta que o
                                                        total de atendimentos
                                                        alcançar.
                                                    </p>
                                                </div>

                                                {faixas.map((faixa, i) => (
                                                    <div
                                                        key={faixa.chave}
                                                        className="flex flex-col gap-1"
                                                    >
                                                        <div className="flex items-end gap-2">
                                                            <div className="grid flex-1 gap-1">
                                                                <Label
                                                                    htmlFor={`faixa-${faixa.chave}-inicio`}
                                                                    className="text-xs"
                                                                >
                                                                    A partir de
                                                                    (atendimentos)
                                                                </Label>
                                                                <Input
                                                                    id={`faixa-${faixa.chave}-inicio`}
                                                                    name={`faixas[${i}][a_partir_de]`}
                                                                    type="number"
                                                                    inputMode="numeric"
                                                                    min={0}
                                                                    step={1}
                                                                    defaultValue={
                                                                        faixa.a_partir_de
                                                                    }
                                                                />
                                                            </div>
                                                            <div className="grid flex-1 gap-1">
                                                                <Label
                                                                    htmlFor={`faixa-${faixa.chave}-percentual`}
                                                                    className="text-xs"
                                                                >
                                                                    Percentual
                                                                    (%)
                                                                </Label>
                                                                <Input
                                                                    id={`faixa-${faixa.chave}-percentual`}
                                                                    name={`faixas[${i}][percentual]`}
                                                                    type="number"
                                                                    inputMode="decimal"
                                                                    min={0}
                                                                    max={100}
                                                                    step="0.01"
                                                                    defaultValue={
                                                                        faixa.percentual
                                                                    }
                                                                />
                                                            </div>
                                                            <Button
                                                                type="button"
                                                                variant="ghost"
                                                                size="icon"
                                                                aria-label="Remover faixa"
                                                                disabled={
                                                                    faixas.length ===
                                                                    1
                                                                }
                                                                onClick={() =>
                                                                    setFaixas(
                                                                        faixas.filter(
                                                                            (
                                                                                outra,
                                                                            ) =>
                                                                                outra.chave !==
                                                                                faixa.chave,
                                                                        ),
                                                                    )
                                                                }
                                                            >
                                                                <Trash2 />
                                                            </Button>
                                                        </div>
                                                        <InputError
                                                            message={
                                                                erros[
                                                                    `faixas.${i}.a_partir_de`
                                                                ] ??
                                                                erros[
                                                                    `faixas.${i}.percentual`
                                                                ]
                                                            }
                                                        />
                                                    </div>
                                                ))}

                                                <InputError
                                                    message={erros.faixas}
                                                />

                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                    className="self-start"
                                                    onClick={() =>
                                                        setFaixas([
                                                            ...faixas,
                                                            novaFaixa(),
                                                        ])
                                                    }
                                                >
                                                    <Plus />
                                                    Adicionar faixa
                                                </Button>
                                            </div>
                                        </>
                                    )}
                                </fieldset>

                                <div className="flex items-center gap-3">
                                    <Button disabled={processing}>
                                        Salvar
                                    </Button>
                                    <Button variant="ghost" asChild>
                                        <Link
                                            href={ProfissionalController.index()}
                                        >
                                            Cancelar
                                        </Link>
                                    </Button>
                                </div>
                            </>
                        );
                    }}
                </Form>
            </div>
        </>
    );
}

FormularioDeProfissional.layout = {
    breadcrumbs: [{ title: 'Equipe', href: ProfissionalController.index() }],
};
