/** Lado maior da foto depois de reduzida: nítida no perfil e no cardápio, leve para enviar. */
export const LADO_MAIOR_DA_FOTO = 1080;

/**
 * Tamanho da foto reduzida, mantendo a proporção: 4032 × 3024 (celular) → 1080 × 810. Foto que já
 * cabe não cresce.
 */
export function dimensoesReduzidas(
    largura: number,
    altura: number,
    ladoMaior: number = LADO_MAIOR_DA_FOTO,
): { largura: number; altura: number } {
    const escala = Math.min(1, ladoMaior / Math.max(largura, altura));

    return {
        largura: Math.round(largura * escala),
        altura: Math.round(altura * escala),
    };
}

/** "IMG_1234.HEIC.png" → "IMG_1234.HEIC.jpg": a foto reduzida sai sempre em JPEG. */
export function nomeEmJpeg(nome: string): string {
    const semExtensao = nome.replace(/\.[^.]+$/, '');

    return `${semExtensao === '' ? 'foto' : semExtensao}.jpg`;
}
