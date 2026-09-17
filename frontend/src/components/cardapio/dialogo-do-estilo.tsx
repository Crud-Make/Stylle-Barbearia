import { Form } from '@inertiajs/react';
import CardapioController from '@/actions/App/Http/Controllers/Cardapio/CardapioController';
import CamposDoEstilo from '@/components/cardapio/campos-do-estilo';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { EstiloDeCorteForm } from '@/schemas/cardapio';
import { estiloDeCorteSchema } from '@/schemas/cardapio';
import type { EstiloDeCorteData, OpcaoDeServicoDoCardapioData } from '@/types';

/** O que o diálogo edita: um corte existente ou "novo" (null fecha o diálogo). */
export type EdicaoDeEstilo = EstiloDeCorteData | 'novo' | null;

/** Cadastro e edição de um corte do cardápio, com foto, num diálogo por cima da vitrine. */
export default function DialogoDoEstilo({
    edicao,
    servicos,
    aoFechar,
}: {
    edicao: EdicaoDeEstilo;
    servicos: OpcaoDeServicoDoCardapioData[];
    aoFechar: () => void;
}) {
    const validacao = useSchemaValidation(estiloDeCorteSchema);
    const estilo = edicao === 'novo' ? null : edicao;

    return (
        <Dialog
            open={edicao !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="max-h-[90svh] overflow-y-auto sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>
                        {estilo === null ? 'Novo corte' : 'Editar corte'}
                    </DialogTitle>
                    <DialogDescription>
                        O cliente vê a foto, o nome e o preço do serviço na
                        vitrine.
                    </DialogDescription>
                </DialogHeader>
                {edicao !== null && (
                    <Form<EstiloDeCorteForm>
                        key={estilo?.id ?? 'novo'}
                        {...(estilo === null
                            ? CardapioController.store.form()
                            : CardapioController.update.form(estilo.id))}
                        {...validacao}
                        noValidate
                        onSuccess={aoFechar}
                        className="flex flex-col gap-5"
                    >
                        {({ processing, errors }) => (
                            <>
                                <CamposDoEstilo
                                    estilo={estilo}
                                    servicos={servicos}
                                    erros={errors}
                                />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="ghost">
                                            Voltar
                                        </Button>
                                    </DialogClose>
                                    <Button disabled={processing}>
                                        Salvar
                                    </Button>
                                </DialogFooter>
                            </>
                        )}
                    </Form>
                )}
            </DialogContent>
        </Dialog>
    );
}
