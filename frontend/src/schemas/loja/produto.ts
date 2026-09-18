import { z } from 'zod';
import { centavosDoTexto } from '@/lib/reais-digitados';
import { textoObrigatorio } from '@/schemas/regras';

/** "33,33" ou "33.33" → 33.33; vazio ou inválido → null. */
export function percentualDoTexto(texto: string): number | null {
    const limpo = texto.trim().replace('%', '').replace(',', '.');

    return /^\d+(\.\d{1,2})?$/.test(limpo) ? Number(limpo) : null;
}

/**
 * Espelho de App\Http\Requests\Loja\SalvarProdutoRequest: preço em reais como se digita
 * ("25,00") e comissão de 0 a 100%, opcional.
 */
export const produtoSchema = z.object({
    nome: textoObrigatorio('nome'),
    preco: z
        .string()
        .trim()
        .min(1, 'O campo preço é obrigatório.')
        .refine((v) => centavosDoTexto(v) !== null, {
            message: 'Informe o preço em reais, como 25,00.',
        }),
    comissao_percentual: z
        .string()
        .trim()
        .refine((v) => v === '' || percentualDoTexto(v) !== null, {
            message: 'Informe a comissão em %, como 20 ou 33,33.',
            abort: true,
        })
        .refine((v) => v === '' || (percentualDoTexto(v) ?? 0) <= 100, {
            message: 'A comissão vai de 0 a 100%.',
        }),
});

export type ProdutoForm = z.input<typeof produtoSchema>;
