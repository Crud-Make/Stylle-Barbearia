import { azul, larguraDaParte } from '@/lib/graficos';

/**
 * Barra de uma posição do ranking, na régua do primeiro colocado (o maior valor ocupa a largura
 * toda). O número fica sempre ao lado, escrito: a barra só mostra a distância para o líder.
 */
export default function BarraDoRanking({
    valor,
    maior,
    lider,
}: {
    valor: number;
    maior: number;
    lider: boolean;
}) {
    return (
        <div className="bg-muted h-2.5 rounded-full" aria-hidden="true">
            <div
                className="h-2.5 rounded-full"
                style={{
                    width: larguraDaParte(valor, maior),
                    background: lider ? '#d99a06' : azul.forte,
                }}
            />
        </div>
    );
}
