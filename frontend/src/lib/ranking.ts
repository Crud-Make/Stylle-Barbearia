/** Medalha de uma posição do ranking: ouro, prata e bronze até a 3ª; depois, "4º", "5º"… */
export function medalha(posicao: number): string {
    return ['🥇', '🥈', '🥉'][posicao - 1] ?? `${posicao}º`;
}

/** Contagem com a palavra no singular ou no plural: "1 serviço", "55 serviços". */
export function contagem(
    quantidade: number,
    singular: string,
    plural: string,
): string {
    return `${quantidade} ${quantidade === 1 ? singular : plural}`;
}
