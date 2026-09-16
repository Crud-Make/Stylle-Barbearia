import { z } from 'zod';

/**
 * Peças comuns dos schemas que espelham os Form Requests. As mensagens são as de
 * lang/pt_BR/validation.php, com o nome do campo já traduzido (`attributes`).
 */

/**
 * Tamanho como o `max` do Laravel conta para strings (mb_strlen, em code points), e não como o
 * `.length` do JavaScript, que conta um emoji como dois.
 */
export const atMostCharacters = (limit: number) => (value: string) =>
    Array.from(value).length <= limit;

/** Texto obrigatório com limite de caracteres (`required|string|max`). */
export const textoObrigatorio = (campo: string, max = 255) =>
    z
        .string()
        .trim()
        .min(1, `O campo ${campo} é obrigatório.`)
        .refine(atMostCharacters(max), {
            message: `O campo ${campo} não pode ter mais de ${max} caracteres.`,
            abort: true,
        });

/** Texto opcional com limite de caracteres (`nullable|string|max`). */
export const textoOpcional = (campo: string, max: number) =>
    z
        .string()
        .trim()
        .refine(atMostCharacters(max), {
            message: `O campo ${campo} não pode ter mais de ${max} caracteres.`,
        })
        .optional();

/** Mesma aceitação do `integer` do Laravel (FILTER_VALIDATE_INT) para o que o formulário envia. */
export const pareceInteiro = (valor: string) => /^[+-]?\d+$/.test(valor.trim());

/** Mesma aceitação do `numeric` + `decimal:0,2` do Laravel. */
export const pareceNumero = (valor: string) =>
    valor.trim() !== '' && Number.isFinite(Number(valor));
export const temAteDuasCasas = (valor: string) =>
    /^[+-]?\d*\.?\d{0,2}$/.test(valor.trim());

/** Valores que o `$request->boolean()` do Laravel lê como verdadeiro. */
export const marcado = (valor: unknown) =>
    valor === true || ['1', 'true', 'on', 'yes'].includes(String(valor));

/**
 * Número em texto, com as regras na ordem em que o Laravel as confere: obrigatório, formato
 * (inteiro ou decimal com até duas casas), mínimo e máximo.
 */
export function numeroObrigatorio(
    campo: string,
    { inteiro, min, max }: { inteiro: boolean; min: number; max: number },
) {
    return z
        .string()
        .trim()
        .min(1, `O campo ${campo} é obrigatório.`)
        .refine(inteiro ? pareceInteiro : pareceNumero, {
            message: inteiro
                ? `O campo ${campo} deve ser um número inteiro.`
                : `O campo ${campo} deve ser um número.`,
            abort: true,
        })
        .refine((valor) => inteiro || temAteDuasCasas(valor), {
            message: `O campo ${campo} deve ter no máximo 2 casas decimais.`,
            abort: true,
        })
        .refine((valor) => Number(valor) >= min, {
            message: `O campo ${campo} deve ser pelo menos ${min}.`,
            abort: true,
        })
        .refine((valor) => Number(valor) <= max, {
            message: `O campo ${campo} não pode ser maior que ${max}.`,
        });
}

/** Escolha obrigatória entre valores fechados (`required|enum`). */
export const escolhaObrigatoria = (
    campo: string,
    opcoes: readonly [string, ...string[]],
) =>
    z
        .string()
        .min(1, `O campo ${campo} é obrigatório.`)
        .refine((valor) => opcoes.includes(valor), {
            message: `O valor selecionado para ${campo} é inválido.`,
        });
