/** Há quanto tempo o fiado está aberto, como se fala: "desde hoje", "há 1 dia", "há 50 dias". */
export function tempoEmAberto(dias: number): string {
    if (dias <= 0) {
        return 'desde hoje';
    }

    return dias === 1 ? 'há 1 dia' : `há ${dias} dias`;
}

/** Fiado com mais de 30 dias em aberto merece destaque na lista. */
export function fiadoAntigo(dias: number): boolean {
    return dias > 30;
}
