import { Plus } from 'lucide-react';
import LinhaDeFaixa from '@/components/cadastros/linha-de-faixa';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { useFaixasDeComissao } from '@/hooks/use-faixas-de-comissao';
import type { FaixaComissaoData } from '@/types';

/** Faixas da regra de comissão, com adicionar e remover. */
export default function FaixasDeComissao({
    salvas,
    erros,
}: {
    salvas: FaixaComissaoData[] | null;
    erros: Record<string, string | undefined>;
}) {
    const { faixas, adicionar, remover, podeRemover } =
        useFaixasDeComissao(salvas);

    return (
        <div className="flex flex-col gap-3">
            <div>
                <p className="text-sm font-medium">Faixas</p>
                <p className="text-muted-foreground text-xs">
                    Comissão fixa é uma faixa só, a partir de 0. Na escalonada,
                    vale a faixa mais alta que o total de atendimentos alcançar.
                </p>
            </div>

            {faixas.map((faixa, i) => (
                <LinhaDeFaixa
                    key={faixa.chave}
                    faixa={faixa}
                    indice={i}
                    erro={
                        erros[`faixas.${i}.a_partir_de`] ??
                        erros[`faixas.${i}.percentual`]
                    }
                    podeRemover={podeRemover}
                    aoRemover={() => remover(faixa.chave)}
                />
            ))}

            <InputError message={erros.faixas} />

            <Button
                type="button"
                variant="outline"
                size="sm"
                className="self-start"
                onClick={adicionar}
            >
                <Plus />
                Adicionar faixa
            </Button>
        </div>
    );
}
