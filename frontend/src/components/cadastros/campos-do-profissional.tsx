import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import CampoDaFoto from '@/components/cadastros/campo-da-foto';
import Campo from '@/components/cadastros/campo';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import { Input } from '@/components/ui/input';
import { nomesDePapel } from '@/lib/formato';
import { papeis } from '@/schemas/cadastros/profissional';
import type { ProfissionalData } from '@/types';

/** Dados do integrante da equipe: nome, foto, papel, nível e situação. */
export default function CamposDoProfissional({
    profissional,
    erros,
}: {
    profissional: ProfissionalData | null;
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <Campo id="nome" rotulo="Nome" erro={erros.nome}>
                <Input
                    id="nome"
                    name="nome"
                    defaultValue={profissional?.nome}
                    required
                    autoFocus
                />
            </Campo>

            <CampoDaFoto profissional={profissional} erro={erros.foto} />

            <div className="grid gap-6 sm:grid-cols-2">
                <CampoDeSelecao
                    id="papel"
                    rotulo="Papel"
                    erro={erros.papel}
                    opcoes={papeis}
                    nomes={nomesDePapel}
                    valorInicial={profissional?.papel ?? 'barbeiro'}
                />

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
                        defaultValue={profissional?.nivel ?? ''}
                    />
                </Campo>
            </div>

            <div className="flex flex-col gap-3">
                <CaixaDeMarcacao
                    id="faz_atendimento"
                    rotulo="Faz atendimentos"
                    marcadaInicialmente={profissional?.faz_atendimento ?? true}
                />
                <CaixaDeMarcacao
                    id="ativo"
                    rotulo="Ativo na equipe"
                    marcadaInicialmente={profissional?.ativo ?? true}
                />
            </div>
        </>
    );
}
