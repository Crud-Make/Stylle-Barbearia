import { z } from 'zod';
import { atMostCharacters } from '@/schemas/regras';

/**
 * Espelho de App\Http\Requests\Agendar\AgendarPeloLinkRequest para os campos digitados. Barbeiro,
 * serviços, dia e hora saem de botões; o formato do WhatsApp quem confere é o servidor.
 */
export const agendarSchema = z.object({
    nome: z
        .string()
        .trim()
        .min(1, 'O campo nome é obrigatório.')
        .refine((valor) => Array.from(valor).length >= 2, {
            message: 'O campo nome deve ter pelo menos 2 caracteres.',
            abort: true,
        })
        .refine(atMostCharacters(80), {
            message: 'O campo nome não pode ter mais de 80 caracteres.',
        }),
    telefone: z.string().trim().min(1, 'O campo telefone é obrigatório.'),
    // Escondidos: vêm das escolhas na tela e só voltam com erro do servidor.
    chave_idempotencia: z.string().optional(),
    profissional_id: z.string().optional(),
    data: z.string().optional(),
    hora: z.string().optional(),
    servicos: z.array(z.string()).optional(),
});

export type AgendarForm = z.input<typeof agendarSchema>;
