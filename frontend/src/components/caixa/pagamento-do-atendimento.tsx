import { formasDePagamento } from '@/components/caixa/campos-do-atendimento';
import EscolhaEmBotoes, {
    classeDeBotaoGrande,
} from '@/components/caixa/escolha-em-botoes';
import { cn } from '@/lib/utils';
import ValorDoAtendimento from '@/components/caixa/valor-do-atendimento';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import type { useAtendimentoComCombo } from '@/hooks/use-atendimento-com-combo';

type Estado = ReturnType<typeof useAtendimentoComCombo>;

const opcoes = [
    ...formasDePagamento,
    { valor: 'fiado', rotulo: '💸 Inadimplente' },
    { valor: 'plano', rotulo: '💎 Plano' },
];

/**
 * Pagando pelo plano: sem cliente com combo ativo, o aviso de como vender um; com combo e algo a
 * pagar (um extra), a forma de pagamento só do que sobrar.
 */
function PeloPlano({ estado, erro }: { estado: Estado; erro?: string }) {
    if (estado.combo === null) {
        return (
            <>
                <p className="rounded-lg border border-amber-500/50 bg-amber-50 px-4 py-3 text-sm dark:bg-amber-950/40">
                    {estado.cliente === null
                        ? 'Escolha o cliente do plano.'
                        : `${estado.cliente.nome} não tem plano ativo.`}{' '}
                    Para cadastrar o cliente num plano, use{' '}
                    <strong>Vender combo</strong>, no topo do caixa.
                </p>
                <InputError message={erro} />
            </>
        );
    }

    if ((estado.cobrado ?? 1) > 0) {
        return (
            <EscolhaEmBotoes
                nome="forma_pagamento"
                rotulo="Forma de pagamento do que sobrar"
                opcoes={formasDePagamento}
                erro={erro}
            />
        );
    }

    return <input type="hidden" name="forma_pagamento" value="" />;
}

/** O botão do plano em dourado, para o VIP saltar aos olhos. */
const classeDoPlano =
    'border-amber-500 font-semibold text-amber-600 dark:text-amber-400 data-[state=on]:border-amber-500 data-[state=on]:bg-amber-500 data-[state=on]:text-white';

/** Valor cobrado, caixinha e o pagamento: Pix, Dinheiro, Cartão ou o plano do cliente. */
export default function PagamentoDoAtendimento({
    estado,
    erros,
}: {
    estado: Estado;
    erros: Record<string, string | undefined>;
}) {
    const plano = estado.pagamento === 'plano';

    return (
        <>
            <ValorDoAtendimento
                tabela={estado.tabela}
                valor={estado.valor}
                aoMudar={estado.setValorDigitado}
                erros={erros}
            />
            <div className="grid gap-2">
                <Label>Forma de pagamento</Label>
                <ToggleGroup
                    type="single"
                    value={estado.pagamento}
                    onValueChange={(novo) =>
                        novo !== '' && estado.setPagamento(novo)
                    }
                    className="flex flex-wrap gap-2"
                    aria-label="Forma de pagamento"
                >
                    {opcoes.map((opcao) => (
                        <ToggleGroupItem
                            key={opcao.valor}
                            value={opcao.valor}
                            className={cn(
                                classeDeBotaoGrande,
                                opcao.valor === 'plano' && classeDoPlano,
                            )}
                        >
                            {opcao.rotulo}
                        </ToggleGroupItem>
                    ))}
                </ToggleGroup>
                {!plano && (
                    <input
                        type="hidden"
                        name="forma_pagamento"
                        value={estado.pagamento}
                    />
                )}
                {!plano && <InputError message={erros.forma_pagamento} />}
                {estado.pagamento === 'fiado' && (
                    <p className="text-muted-foreground text-sm">
                        💸 Fica a receber do cliente, sem caixinha. Quando ele
                        pagar, toque em <strong>Recebi</strong> no menu
                        Inadimplentes.
                    </p>
                )}
            </div>
            {plano && (
                <PeloPlano estado={estado} erro={erros.forma_pagamento} />
            )}
        </>
    );
}
