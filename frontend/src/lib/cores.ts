/** Dinheiro que entra (atendimento, venda, caixinha, sobra no caixa). */
export const corDeEntrada = 'text-emerald-600 dark:text-emerald-400';

/** Dinheiro que sai ou falta (saída, vale, falta no fechamento). */
export const corDeSaida = 'text-red-600 dark:text-red-400';

/** Verde se positivo, vermelho se negativo, sem cor se zero. */
export function corDoSaldo(centavos: number): string | undefined {
    if (centavos === 0) {
        return undefined;
    }

    return centavos > 0 ? corDeEntrada : corDeSaida;
}
