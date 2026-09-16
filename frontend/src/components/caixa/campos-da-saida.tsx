import { useState } from 'react';
import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import CampoDeDinheiro from '@/components/caixa/campo-de-dinheiro';
import CampoDeProfissional from '@/components/caixa/campo-de-profissional';
import { Input } from '@/components/ui/input';
import { nomesDeCategoriaDespesa, nomesDeFormaPagamento } from '@/lib/formato';
import type {
    CategoriaDespesa,
    FormaPagamento,
    ProfissionalDoValeData,
} from '@/types';

const categorias = [
    'contas',
    'produtos',
    'vale',
    'outros',
] as const satisfies readonly CategoriaDespesa[];

const formas = [
    'dinheiro',
    'pix',
    'cartao',
] as const satisfies readonly FormaPagamento[];

/** Campos da saída: tipo, descrição, valor e forma; no vale, quem recebeu e o desconto. */
export default function CamposDaSaida({
    profissionais,
    erros,
}: {
    profissionais: ProfissionalDoValeData[];
    erros: Record<string, string | undefined>;
}) {
    const [categoria, setCategoria] = useState<CategoriaDespesa>('contas');
    const vale = categoria === 'vale';

    return (
        <>
            <CampoDeSelecao
                id="categoria"
                rotulo="Tipo de saída"
                erro={erros.categoria}
                opcoes={categorias}
                nomes={nomesDeCategoriaDespesa}
                valorInicial="contas"
                aoMudar={setCategoria}
            />
            <Campo id="descricao" rotulo="Descrição" erro={erros.descricao}>
                <Input
                    id="descricao"
                    name="descricao"
                    placeholder={vale ? 'Ex.: Vale da semana' : 'Ex.: Internet'}
                    autoComplete="off"
                    required
                    autoFocus
                />
            </Campo>
            <div className="grid gap-4 sm:grid-cols-2">
                <CampoDeDinheiro
                    id="valor"
                    rotulo="Valor"
                    erro={erros.valor}
                    focar={false}
                />
                <CampoDeSelecao
                    id="forma_pagamento"
                    rotulo="Pago com"
                    erro={erros.forma_pagamento}
                    opcoes={formas}
                    nomes={nomesDeFormaPagamento}
                    valorInicial="dinheiro"
                />
            </div>
            {vale && (
                <>
                    <CampoDeProfissional
                        profissionais={profissionais}
                        erro={erros.profissional_id}
                    />
                    <CaixaDeMarcacao
                        id="descontar_da_comissao"
                        rotulo="Descontar da comissão"
                        marcadaInicialmente
                    />
                </>
            )}
        </>
    );
}
