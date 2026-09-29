import { Head } from '@inertiajs/react';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import LinhaDeProfissional from '@/components/cadastros/linha-de-profissional';
import PedidosDeAcesso from '@/components/cadastros/pedidos-de-acesso';
import { Cabecalho, Tabela, Vazia } from '@/components/cadastros/tabela';
import type { PedidosDeAcessoData, ProfissionalData } from '@/types';

export default function Profissionais({
    profissionais,
    podeGerenciar,
    acesso,
}: {
    profissionais: ProfissionalData[];
    podeGerenciar: boolean;
    acesso: PedidosDeAcessoData | null;
}) {
    const colunas = [
        'Nome',
        'Papel',
        'Atende',
        'Como ganha',
        ...(podeGerenciar ? ['Acesso'] : []),
        'Situação',
        ...(podeGerenciar ? [''] : []),
    ];

    return (
        <>
            <Head title="Equipe" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <CabecalhoDaLista
                    titulo="💈 Equipe"
                    descricao="Dono, atendentes e barbeiros, com quanto cada um ganha: a porcentagem dos serviços ou o salário fixo por mês."
                    novo={
                        podeGerenciar
                            ? {
                                  rotulo: 'Novo profissional',
                                  href: ProfissionalController.create(),
                              }
                            : null
                    }
                />

                {acesso !== null && <PedidosDeAcesso acesso={acesso} />}

                <Tabela>
                    <Cabecalho colunas={colunas} />
                    <tbody>
                        {profissionais.length === 0 && (
                            <Vazia
                                colunas={colunas.length}
                                texto="Ninguém cadastrado na equipe."
                            />
                        )}
                        {profissionais.map((profissional) => (
                            <LinhaDeProfissional
                                key={profissional.id}
                                profissional={profissional}
                                podeGerenciar={podeGerenciar}
                            />
                        ))}
                    </tbody>
                </Tabela>
            </div>
        </>
    );
}

Profissionais.layout = {
    breadcrumbs: [{ title: 'Equipe', href: ProfissionalController.index() }],
};
