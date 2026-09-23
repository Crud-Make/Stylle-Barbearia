import { Form } from '@inertiajs/react';
import { useState } from 'react';
import AtendimentoController from '@/actions/App/Http/Controllers/Caixa/AtendimentoController';
import {
    BotaoInfantil,
    CampoDeObservacao,
    formasDePagamento,
} from '@/components/caixa/campos-do-atendimento';
import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import EscolhaDeServicos from '@/components/caixa/escolha-de-servicos';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import ValorDoAtendimento from '@/components/caixa/valor-do-atendimento';
import { Button } from '@/components/ui/button';
import { DialogClose, DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { textoDeCentavos } from '@/lib/reais-digitados';
import type { AtendimentoDoCaixaData, OpcoesDeAtendimentoData } from '@/types';

function BotoesDaAlteracao({ processando }: { processando: boolean }) {
    return (
        <DialogFooter>
            <DialogClose asChild>
                <Button type="button" variant="outline">
                    Cancelar
                </Button>
            </DialogClose>
            <Button type="submit" disabled={processando}>
                {processando && <Spinner />}
                Salvar alteração
            </Button>
        </DialogFooter>
    );
}

/** Serviços escolhidos e o valor: segue a tabela se não havia desconto, senão fica o cobrado. */
function useValorDaAlteracao(
    atendimento: AtendimentoDoCaixaData,
    opcoes: OpcoesDeAtendimentoData,
) {
    const precoDe = (ids: string[]) =>
        opcoes.servicos
            .filter((s) => ids.includes(s.id))
            .reduce((soma, s) => soma + s.precoCentavos, 0);
    const [servicos, setServicos] = useState(atendimento.servicoIds);
    const [valorDigitado, setValorDigitado] = useState<string | null>(
        precoDe(atendimento.servicoIds) === atendimento.valorCentavos
            ? null
            : textoDeCentavos(atendimento.valorCentavos),
    );
    const tabela = precoDe(servicos);

    return {
        servicos,
        setServicos,
        tabela,
        valor: valorDigitado ?? textoDeCentavos(tabela),
        setValorDigitado,
    };
}

/**
 * O lançamento já preenchido para corrigir (canetinha). Sem desconto, o valor segue a tabela ao
 * acrescentar ou tirar serviço; com desconto, fica o valor cobrado até ser digitado outro.
 */
export default function FormularioDeAlteracao({
    caixaId,
    atendimento,
    opcoes,
    aoSalvar,
}: {
    caixaId: string;
    atendimento: AtendimentoDoCaixaData;
    opcoes: OpcoesDeAtendimentoData;
    aoSalvar: () => void;
}) {
    const { servicos, setServicos, tabela, valor, setValorDigitado } =
        useValorDaAlteracao(atendimento, opcoes);
    const cliente =
        opcoes.clientes.find((c) => c.id === atendimento.clienteId) ?? null;

    return (
        <Form
            {...AtendimentoController.update.form([caixaId, atendimento.id])}
            options={{ preserveScroll: true }}
            onSuccess={aoSalvar}
            noValidate
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <EscolhaEmBotoes
                        nome="profissional_id"
                        rotulo="Barbeiro"
                        opcoes={opcoes.barbeiros.map((b) => ({
                            valor: b.id,
                            rotulo: b.nome,
                        }))}
                        valorInicial={atendimento.profissionalId}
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
                        caixinhaInicial={
                            atendimento.caixinhaCentavos > 0
                                ? textoDeCentavos(atendimento.caixinhaCentavos)
                                : undefined
                        }
                        erros={errors}
                    />
                    <EscolhaEmBotoes
                        nome="forma_pagamento"
                        rotulo="Forma de pagamento"
                        opcoes={formasDePagamento}
                        valorInicial={atendimento.formaPagamento ?? ''}
                        erro={errors.forma_pagamento}
                    />
                    <EscolhaDeCliente
                        clientes={opcoes.clientes}
                        inicial={cliente}
                        erro={
                            errors.cliente_id ??
                            errors.cliente_novo ??
                            errors.cliente_novo_telefone
                        }
                    />
                    <BotaoInfantil inicial={atendimento.infantil} />
                    <CampoDeObservacao
                        erro={errors.observacao}
                        inicial={atendimento.observacao}
                    />
                    <BotoesDaAlteracao processando={processing} />
                </>
            )}
        </Form>
    );
}
