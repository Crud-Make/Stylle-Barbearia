/** Fundos de troco de um toque na abertura do caixa, em centavos. */
export const FUNDOS_RAPIDOS = [0, 5000, 10000, 20000] as const;

/** "Bom dia" até 11h59, "Boa tarde" até 17h59, "Boa noite" depois. */
export function saudacao(hora: number): string {
    if (hora < 12) {
        return 'Bom dia';
    }

    return hora < 18 ? 'Boa tarde' : 'Boa noite';
}

/** 5000 → "50,00": o formato que o campo de dinheiro aceita e o servidor normaliza. */
export function centavosNoCampo(centavos: number): string {
    return (centavos / 100).toFixed(2).replace('.', ',');
}
