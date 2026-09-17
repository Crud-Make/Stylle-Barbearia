import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { useInitials } from '@/hooks/use-initials';

/**
 * Foto de perfil de um integrante da equipe; sem foto (ou se a imagem não carregar), as
 * iniciais. O nome sempre aparece ao lado, por isso a imagem é decorativa (alt vazio).
 */
export default function FotoDoProfissional({
    nome,
    fotoUrl,
    className,
    classeDasIniciais,
}: {
    nome: string;
    fotoUrl: string | null;
    className?: string;
    classeDasIniciais?: string;
}) {
    const iniciais = useInitials();

    return (
        <Avatar className={className}>
            {fotoUrl !== null && (
                <AvatarImage src={fotoUrl} alt="" className="object-cover" />
            )}
            <AvatarFallback className={classeDasIniciais} aria-hidden>
                {iniciais(nome)}
            </AvatarFallback>
        </Avatar>
    );
}
