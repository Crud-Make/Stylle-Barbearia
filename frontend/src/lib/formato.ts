import type { CategoriaServico, Papel, Periodo } from '@/types';

const reais = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});

/** Valor decimal vindo do servidor ("30.00") em reais: "R$ 30,00". */
export function formatarDinheiro(valor: string): string {
    return reais.format(Number(valor));
}

/** Percentual decimal ("50.00") sem zeros à toa: "50%", "12,5%". */
export function formatarPercentual(valor: string): string {
    return `${Number(valor).toLocaleString('pt-BR', { maximumFractionDigits: 2 })}%`;
}

/**
 * Telefone em E.164 como se lê no Brasil: "+5561999998888" vira "(61) 99999-8888". Número de
 * fora do Brasil fica como está.
 */
export function formatarTelefone(telefone: string): string {
    const nacional = /^\+55(\d{2})(\d{4,5})(\d{4})$/.exec(telefone);

    return nacional === null
        ? telefone
        : `(${nacional[1]}) ${nacional[2]}-${nacional[3]}`;
}

export const nomesDeCategoria: Record<CategoriaServico, string> = {
    comum: 'Comum',
    extra: 'Extra',
    combo: 'Combo',
};

export const nomesDePapel: Record<Papel, string> = {
    dono: 'Dono',
    atendente: 'Atendente',
    barbeiro: 'Barbeiro',
};

export const nomesDePeriodo: Record<Periodo, string> = {
    semanal: 'Semanal',
    mensal: 'Mensal',
};
