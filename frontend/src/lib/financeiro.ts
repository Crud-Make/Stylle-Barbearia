/**
 * Quanto o valor mudou em relação ao anterior, em % inteiro ("+12", "-5"). Sem base para comparar
 * (anterior zero ou negativo), null: percentual sobre prejuízo engana mais do que ajuda.
 */
export function variacao(atual: number, anterior: number): number | null {
    if (anterior <= 0) {
        return null;
    }

    return Math.round(((atual - anterior) / anterior) * 100);
}

/**
 * Como citar o mês anterior na comparação: "agosto" quando é o mês inteiro, "agosto (até 16/08)"
 * quando é só um trecho, para a comparação ser justa com o mês que ainda corre.
 */
export function mesDaComparacao(mes: string, ateODia: string): string {
    const [ano, numero] = mes.split('-').map(Number);
    const ultimoDia = new Date(Date.UTC(ano, numero, 0)).getUTCDate();
    const nome = new Date(Date.UTC(ano, numero - 1, 15)).toLocaleDateString(
        'pt-BR',
        { month: 'long', timeZone: 'UTC' },
    );

    return Number(ateODia.slice(8, 10)) === ultimoDia
        ? nome
        : `${nome} (até ${ateODia.slice(8, 10)}/${ateODia.slice(5, 7)})`;
}
