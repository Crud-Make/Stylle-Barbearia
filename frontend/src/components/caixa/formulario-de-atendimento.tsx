import { Form } from '@inertiajs/react';
import AtendimentoController from '@/actions/App/Http/Controllers/Caixa/AtendimentoController';
import {
    BotaoInfantil,
    CampoDeObservacao,
} from '@/components/caixa/campos-do-atendimento';
import CorteEServicos from '@/components/caixa/corte-e-servicos';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import PagamentoDoAtendimento from '@/components/caixa/pagamento-do-atendimento';
import ClienteECombo from '@/components/combos/cliente-e-combo';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { useAtendimentoComCombo } from '@/hooks/use-atendimento-com-combo';
import { formatarCentavos } from '@/lib/formato';
import type { OpcoesDeAtendimentoData } from '@/types';

function BotaoDeRegistrar({
    processando,
    cobrado,
    comCombo,
}: {
    processando: boolean;
    cobrado: number | null;
    comCombo: boolean;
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
                {comCombo && ' · usa 1 do combo'}
            </Button>
        </DialogFooter>
    );
}

/**
 * Formulário do atendimento: barbeiro, cliente (e o combo dele), corte do cardápio, serviços (a
 * soma sugere o valor), valor e pagamento.
 */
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
    const estado = useAtendimentoComCombo(opcoes);
    const barbeiros = opcoes.barbeiros.map((b) => ({
        valor: b.id,
        rotulo: b.nome,
    }));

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
                        opcoes={barbeiros}
                        valorInicial={
                            barbeiros.length === 1 ? barbeiros[0].valor : ''
                        }
                        erro={errors.profissional_id}
                    />
                    <ClienteECombo
                        clientes={opcoes.clientes}
                        estado={estado}
                        erro={
                            errors.cliente_id ??
                            errors.cliente_novo ??
                            errors.cliente_novo_telefone
                        }
                    />
                    <CorteEServicos
                        opcoes={opcoes}
                        escolhidos={estado.servicos}
                        aoMudar={estado.setServicos}
                        erros={{
                            ...errors,
                            servicos: errors.servicos ?? errors.assinatura_id,
                        }}
                    />
                    <PagamentoDoAtendimento estado={estado} erros={errors} />
                    <BotaoInfantil />
                    <CampoDeObservacao erro={errors.observacao} />
                    <BotaoDeRegistrar
                        processando={processing}
                        cobrado={estado.cobrado}
                        comCombo={estado.emUso !== null}
                    />
                </>
            )}
        </Form>
    );
}
