import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import FotoDoEstilo from '@/components/cardapio/foto-do-estilo';
import { Input } from '@/components/ui/input';
import { usePreviaDaFoto } from '@/hooks/use-previa-da-foto';
import { tiposDeFoto } from '@/schemas/cadastros/foto';

/** Foto de referência do corte, com prévia; quem já tem foto pode removê-la. */
export default function CampoDaFotoDoEstilo({
    nome,
    fotoAtual,
    erro,
}: {
    nome: string;
    fotoAtual: string | null;
    erro?: string;
}) {
    const { previa, remover, setRemover, aoEscolher } =
        usePreviaDaFoto(fotoAtual);

    return (
        <Campo
            id="foto"
            rotulo="Foto do corte"
            dica="JPG, PNG ou WebP; foto do celular é reduzida sozinha. De preferência em pé (retrato)."
            erro={erro}
        >
            <div className="flex items-center gap-4">
                <FotoDoEstilo
                    nome={nome}
                    fotoUrl={previa}
                    className="aspect-[4/5] w-20 shrink-0 rounded-md text-2xl"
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
