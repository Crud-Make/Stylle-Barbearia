import { telefoneContem } from '@/lib/telefone';

/** Texto sem acento e em minúsculas, para busca. */
export function normalizar(texto: string): string {
    return texto
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase();
}

/**
 * Clientes cujo nome ou telefone casa com o termo digitado, até `limite`. O telefone vale em
 * qualquer formato ("061 9 9999-8888", "+55 61…", sem o 9).
 */
export function filtrarClientes<
    T extends { nome: string; telefone: string | null },
>(clientes: T[], termo: string, limite = 5): T[] {
    const texto = normalizar(termo.trim());
    if (texto === '') {
        return [];
    }

    return clientes
        .filter(
            (c) =>
                normalizar(c.nome).includes(texto) ||
                (c.telefone !== null && telefoneContem(c.telefone, termo, 3)),
        )
        .slice(0, limite);
}

/** Soma das durações em "1h30" ou "45 min". */
export function formatarDuracao(minutos: number): string {
    if (minutos < 60) {
        return `${minutos} min`;
    }

    const resto = minutos % 60;

    return resto === 0
        ? `${minutos / 60}h`
        : `${Math.floor(minutos / 60)}h${String(resto).padStart(2, '0')}`;
}
