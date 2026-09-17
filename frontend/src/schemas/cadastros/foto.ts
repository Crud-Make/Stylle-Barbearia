/**
 * Espelho das regras de "foto" do App\Http\Requests\Cadastros\SalvarProfissionalRequest
 * (nullable|image|mimes:jpg,png,webp|max:2048), com as mensagens do messages() dele e na mesma
 * ordem: primeiro o tipo, depois o tamanho.
 *
 * O tipo aqui é o que o navegador informa; o servidor confere pelo conteúdo. Tipo desconhecido
 * (vazio) passa, para nunca recusar o que o servidor aceitaria.
 */

export const tiposDeFoto = ['image/jpeg', 'image/png', 'image/webp'] as const;

/** 2048 kilobytes, como o max:2048 do Laravel conta arquivos. */
export const tamanhoMaximoDaFoto = 2048 * 1024;

export const mensagemDeTipoDaFoto =
    'A foto deve ser uma imagem JPG, PNG ou WebP.';
export const mensagemDeTamanhoDaFoto = 'A foto deve ter no máximo 2 MB.';

/** Arquivo escolhido de verdade: o input vazio envia um File sem nome e sem bytes. */
export function fotoEscolhida(valor: unknown): valor is File {
    return (
        typeof File !== 'undefined' &&
        valor instanceof File &&
        (valor.name !== '' || valor.size > 0)
    );
}

/** Mensagem do primeiro problema da foto, ou null quando ela passa (ou não foi escolhida). */
export function problemaDaFoto(valor: unknown): string | null {
    if (!fotoEscolhida(valor)) {
        return null;
    }

    if (
        valor.type !== '' &&
        !(tiposDeFoto as readonly string[]).includes(valor.type)
    ) {
        return mensagemDeTipoDaFoto;
    }

    return valor.size > tamanhoMaximoDaFoto ? mensagemDeTamanhoDaFoto : null;
}
