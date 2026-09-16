import { Form } from '@inertiajs/react';
import { useState } from 'react';
import AtendimentoController from '@/actions/App/Http/Controllers/Caixa/AtendimentoController';
import Campo from '@/components/cadastros/campo';
import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import EscolhaDeServicos from '@/components/caixa/escolha-de-servicos';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import ValorDoAtendimento from '@/components/caixa/valor-do-atendimento';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import { centavosDoTexto, textoDeCentavos } from '@/lib/reais-digitados';
import type { OpcoesDeAtendimentoData } from '@/types';

const formas = Object.entries(nomesDeFormaPagamento).map(([valor, rotulo]) => ({
    valor,
    rotulo,
}));

function CampoDeObservacao({ erro }: { erro?: string }) {
    return (
        <Campo id="observacao" rotulo="Observação (opcional)" erro={erro}>
            <textarea
                id="observacao"
                name="observacao"
                rows={2}
                className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
            />
        </Campo>
    );
}

function BotaoDeRegistrar({
    processando,
    cobrado,
}: {
    processando: boolean;
    cobrado: number | null;
}) {
    return (
        <DialogFooter>
            <Button
                type="submit"
                size="lg"
                disabled={processando}
                className="h-12 w-full text-base sm:w-auto"
            >
                {processando && <Spinner />}
                Registrar
                {cobrado !== null && cobrado > 0
                    ? ` ${formatarCentavos(cobrado)}`
                    : ''}
            </Button>
        </DialogFooter>
    );
}

/** Formulário do atendimento: barbeiro, serviços (a soma sugere o valor), pagamento e cliente. */
export default function FormularioDeAtendimento({
    caixaId,
    chave,
    opcoes,
    aoRegistrar,
}: {
    caixaId: string;
    chave: string;
    opcoes: OpcoesDeAtendimentoData;
    aoRegistrar: () => void;
}) {
    const [servicos, setServicos] = useState<string[]>([]);
    const [valorDigitado, setValorDigitado] = useState<string | null>(null);
    const tabela = opcoes.servicos
        .filter((s) => servicos.includes(s.id))
        .reduce((soma, s) => soma + s.precoCentavos, 0);
    const valor = valorDigitado ?? textoDeCentavos(tabela);
    const cobrado = centavosDoTexto(valor);

    return (
        <Form
            {...AtendimentoController.store.form(caixaId)}
            options={{ preserveScroll: true }}
            onSuccess={aoRegistrar}
            noValidate
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <EscolhaEmBotoes
                        nome="profissional_id"
                        rotulo="Barbeiro"
                        opcoes={opcoes.barbeiros.map((b) => ({
                            valor: b.id,
                            rotulo: b.nome,
                        }))}
                        valorInicial={
                            opcoes.barbeiros.length === 1
                                ? opcoes.barbeiros[0].id
                                : ''
                        }
                        erro={errors.profissional_id}
                    />
                    <EscolhaDeServicos
                        servicos={opcoes.servicos}
                        escolhidos={servicos}
                        aoMudar={setServicos}
                        erro={errors.servicos ?? errors['servicos.0']}
                    />
                    <ValorDoAtendimento
                        tabela={tabela}
                        valor={valor}
                        aoMudar={setValorDigitado}
                        erros={errors}
                    />
                    <EscolhaEmBotoes
                        nome="forma_pagamento"
                        rotulo="Forma de pagamento"
                        opcoes={formas}
                        erro={errors.forma_pagamento}
                    />
                    <EscolhaDeCliente
                        clientes={opcoes.clientes}
                        erro={errors.cliente_id}
                    />
                    <CampoDeObservacao erro={errors.observacao} />
                    <BotaoDeRegistrar
                        processando={processing}
                        cobrado={cobrado}
                    />
                </>
            )}
        </Form>
    );
}
