import type { ChangeEvent } from 'react';
import { useEffect, useState } from 'react';

/**
 * Prévia da foto no formulário da equipe: a imagem escolhida no input (object URL, liberada ao
 * trocar ou sair da tela); sem escolha, a foto atual, ou nenhuma se "remover" estiver marcado.
 */
export function usePreviaDaFoto(fotoAtual: string | null) {
    const [escolhida, setEscolhida] = useState<string | null>(null);
    const [remover, setRemover] = useState(false);

    useEffect(
        () => () => {
            if (escolhida !== null) {
                URL.revokeObjectURL(escolhida);
            }
        },
        [escolhida],
    );

    const aoEscolher = (evento: ChangeEvent<HTMLInputElement>): void => {
        const arquivo = evento.target.files?.[0];

        setEscolhida(
            arquivo === undefined ? null : URL.createObjectURL(arquivo),
        );
    };

    return {
        previa: escolhida ?? (remover ? null : fotoAtual),
        remover,
        setRemover,
        aoEscolher,
    };
}
