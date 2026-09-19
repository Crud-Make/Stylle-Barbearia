/** Meses na ordem, com o número de dois dígitos que vai para o servidor ("09"). */
export const MESES = [
    'Janeiro',
    'Fevereiro',
    'Março',
    'Abril',
    'Maio',
    'Junho',
    'Julho',
    'Agosto',
    'Setembro',
    'Outubro',
    'Novembro',
    'Dezembro',
].map((nome, i) => ({ valor: String(i + 1).padStart(2, '0'), nome }));

export type PartesDoAniversario = { dia: string; mes: string; ano: string };

/** Quantos dias o mês pode ter num aniversário: fevereiro aceita 29 (quem nasceu em ano bissexto). */
export function diasDoMes(mes: string): number {
    if (mes === '02') {
        return 29;
    }

    return ['04', '06', '09', '11'].includes(mes) ? 30 : 31;
}

/** "22/09/1995" (como o servidor devolve) em dia, mês e ano; vazio vira partes vazias. */
export function separarAniversario(
    texto: string | null | undefined,
): PartesDoAniversario {
    const [dia = '', mes = '', ano = ''] = (texto ?? '').split('/');

    return { dia, mes, ano };
}

/**
 * O que vai para o servidor: "22/09" ou, com o ano de 4 dígitos, "22/09/1995". Sem dia ou sem
 * mês, fica vazio (o servidor avisa que falta).
 */
export function juntarAniversario({
    dia,
    mes,
    ano,
}: PartesDoAniversario): string {
    if (dia === '' || mes === '') {
        return '';
    }

    return ano.length === 4 ? `${dia}/${mes}/${ano}` : `${dia}/${mes}`;
}
