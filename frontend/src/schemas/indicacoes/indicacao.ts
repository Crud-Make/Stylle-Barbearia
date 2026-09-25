import { z } from 'zod';
import { atMostCharacters } from '@/schemas/regras';

/**
 * Espelho de App\Http\Requests\Indicacoes\RegistrarIndicacaoRequest: o cliente que indicou e o nome
 * de quem ele trouxe. Se o cliente existe fica só no servidor.
 */
export const indicacaoSchema = z.object({
    chave_idempotencia: z.unknown().optional(),
    cliente_id: z.string().trim().min(1, 'Escolha o cliente que indicou.'),
    indicado_nome: z
        .string()
        .trim()
        .min(1, 'Informe o nome de quem foi indicado.')
        .refine(atMostCharacters(255), {
            message:
                'O campo nome do indicado não pode ter mais de 255 caracteres.',
        }),
});

export type IndicacaoForm = z.input<typeof indicacaoSchema>;
