import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { Input } from '@/components/ui/input';
import { usePreviaDaFoto } from '@/hooks/use-previa-da-foto';
import { tiposDeFoto } from '@/schemas/cadastros/foto';
import type { ProfissionalData } from '@/types';

/** Foto de perfil opcional, com prévia; quem já tem foto pode removê-la. */
export default function CampoDaFoto({
    profissional,
    erro,
}: {
    profissional: ProfissionalData | null;
    erro?: string;
}) {
    const fotoAtual = profissional?.foto_url ?? null;
    const { previa, remover, setRemover, aoEscolher } =
        usePreviaDaFoto(fotoAtual);

    return (
        <Campo
            id="foto"
            rotulo="Foto (opcional)"
            dica="JPG, PNG ou WebP; foto do celular é reduzida sozinha. Sem foto, aparecem as iniciais."
            erro={erro}
        >
            <div className="flex items-center gap-4">
                <FotoDoProfissional
                    nome={profissional?.nome ?? ''}
                    fotoUrl={previa}
                    className="size-16"
                    classeDasIniciais="text-lg font-semibold"
                />
                <Input
                    id="foto"
                    name="foto"
                    type="file"
                    accept={tiposDeFoto.join(',')}
                    onChange={aoEscolher}
                />
            </div>
            {fotoAtual !== null && (
                <CaixaDeMarcacao
                    id="remover_foto"
                    rotulo="Remover a foto atual"
                    marcada={remover}
                    aoMudar={setRemover}
                />
            )}
        </Campo>
    );
}
