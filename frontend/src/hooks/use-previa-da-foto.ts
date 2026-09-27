import type { ChangeEvent } from 'react';
import { useEffect, useState } from 'react';
import { dimensoesReduzidas, nomeEmJpeg } from '@/lib/foto';
import { tiposDeFoto } from '@/schemas/cadastros/foto';

/**
 * Foto do celular (3 a 5 MB) reduzida no navegador para JPEG com lado maior de 1080 px: cabe no
 * limite do servidor (2 MB) e no corpo da função da Vercel (4,5 MB), e sobe rápido. Tipo que o
 * servidor não aceita, falha ao desenhar ou resultado maior que o original: segue o original, e a
 * validação de sempre decide.
 */
async function reduzirFoto(arquivo: File): Promise<File> {
    if (!(tiposDeFoto as readonly string[]).includes(arquivo.type)) {
        return arquivo;
    }

    try {
        const imagem = await createImageBitmap(arquivo);
        const { largura, altura } = dimensoesReduzidas(
            imagem.width,
            imagem.height,
        );
        const tela = document.createElement('canvas');
        tela.width = largura;
        tela.height = altura;
        const pincel = tela.getContext('2d');

        if (pincel === null) {
            return arquivo;
        }

        // PNG transparente vira fundo branco, não preto, no JPEG.
        pincel.fillStyle = '#ffffff';
        pincel.fillRect(0, 0, largura, altura);
        pincel.drawImage(imagem, 0, 0, largura, altura);
        imagem.close();

        const reduzida = await new Promise<Blob | null>((pronto) =>
            tela.toBlob(pronto, 'image/jpeg', 0.85),
        );

        return reduzida === null || reduzida.size >= arquivo.size
            ? arquivo
            : new File([reduzida], nomeEmJpeg(arquivo.name), {
                  type: 'image/jpeg',
              });
    } catch {
        return arquivo;
    }
}

/**
 * Prévia da foto no formulário da equipe: a imagem escolhida no input (object URL, liberada ao
 * trocar ou sair da tela); sem escolha, a foto atual, ou nenhuma se "remover" estiver marcado.
 * A foto escolhida é trocada, no próprio input, pela versão reduzida: é ela que o <Form> envia.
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
        const campo = evento.target;
        const arquivo = campo.files?.[0];

        setEscolhida(
            arquivo === undefined ? null : URL.createObjectURL(arquivo),
        );

        if (arquivo === undefined) {
            return;
        }

        void reduzirFoto(arquivo).then((reduzida) => {
            // Só troca se a pessoa não escolheu outra foto enquanto esta era reduzida.
            if (reduzida !== arquivo && campo.files?.[0] === arquivo) {
                const lista = new DataTransfer();
                lista.items.add(reduzida);
                campo.files = lista.files;
            }
        });
    };

    return {
        previa: escolhida ?? (remover ? null : fotoAtual),
        remover,
        setRemover,
        aoEscolher,
    };
}
