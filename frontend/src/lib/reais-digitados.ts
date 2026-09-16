/** Centavos (3000) como se digita no campo: "30,00". Zero vira campo vazio. */
export function textoDeCentavos(centavos: number): string {
    return centavos === 0 ? '' : (centavos / 100).toFixed(2).replace('.', ',');
}

/**
 * Valor digitado ("30", "30,5", "1.234,56", "R$ 30,00") em centavos, com a mesma regra do
 * servidor (Dinheiro::doTexto). Devolve null quando não reconhece.
 */
export function centavosDoTexto(texto: string): number | null {
    const limpo = texto.replace('R$', '').replace(/\s/g, '');

    if (!/^\d{1,3}(\.\d{3})*(,\d{1,2})?$|^\d+(,\d{1,2})?$/.test(limpo)) {
        return null;
    }

    return Math.round(Number(limpo.replace(/\./g, '').replace(',', '.')) * 100);
}

/** Chave de idempotência do lançamento; sem HTTPS o randomUUID não existe e o fallback cobre. */
export function novaChave(): string {
    if (typeof crypto.randomUUID === 'function') {
        return crypto.randomUUID();
    }

    const bytes = crypto.getRandomValues(new Uint8Array(16));
    bytes[6] = (bytes[6] & 0x0f) | 0x40;
    bytes[8] = (bytes[8] & 0x3f) | 0x80;
    const hex = Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join(
        '',
    );

    return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
}

/** Texto sem acento e minúsculo, para a busca na tela. */
export function normalizarBusca(texto: string): string {
    return texto
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '')
        .toLowerCase();
}
