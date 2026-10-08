import { router } from '@inertiajs/react';
import { Camera } from 'lucide-react';
import { useRef, useState } from 'react';
import { toast } from 'sonner';
import FotoDoBarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/FotoDoBarbeiroController';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { problemaDaFoto, tiposDeFoto } from '@/schemas/cadastros/foto';
import type { ProfissionalData } from '@/types';

/**
 * Foto do barbeiro no topo da tela dele. Quem pode trocar (o dono, ou o próprio barbeiro) toca na
 * foto, escolhe da câmera ou da galeria e ela já é enviada; os outros só veem a foto.
 */
export default function FotoQueTroca({
    profissional,
    podeTrocar,
}: {
    profissional: ProfissionalData;
    podeTrocar: boolean;
}) {
    const entrada = useRef<HTMLInputElement>(null);
    const [enviando, setEnviando] = useState(false);
    const foto = (
        <FotoDoProfissional
            nome={profissional.nome}
            fotoUrl={profissional.foto_url}
            className="size-14"
            classeDasIniciais="text-lg font-semibold"
        />
    );

    if (!podeTrocar) {
        return foto;
    }

    function enviar(arquivo: File | undefined) {
        const problema = problemaDaFoto(arquivo);

        if (problema !== null) {
            toast.error(problema);
        }

        if (arquivo === undefined || problema !== null) {
            return;
        }

        router.post(
            FotoDoBarbeiroController.url(profissional.id),
            { foto: arquivo },
            {
                forceFormData: true,
                preserveScroll: true,
                onStart: () => setEnviando(true),
                onFinish: () => setEnviando(false),
                onError: (erros) =>
                    toast.error(
                        erros.foto ?? 'Não foi possível trocar a foto.',
                    ),
            },
        );
    }

    return (
        <button
            type="button"
            className="relative shrink-0 rounded-full disabled:opacity-60"
            aria-label="Trocar a foto"
            disabled={enviando}
            onClick={() => entrada.current?.click()}
        >
            {foto}
            <span className="bg-primary text-primary-foreground ring-background absolute -right-0.5 -bottom-0.5 flex size-6 items-center justify-center rounded-full ring-2">
                <Camera className="size-3.5" />
            </span>
            <input
                ref={entrada}
                type="file"
                accept={tiposDeFoto.join(',')}
                className="hidden"
                onChange={(evento) => {
                    enviar(evento.target.files?.[0]);
                    evento.target.value = '';
                }}
            />
        </button>
    );
}
