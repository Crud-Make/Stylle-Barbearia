import { z } from 'zod';

/**
 * Espelho de App\Http\Requests\Financeiro\EntrarNoFinanceiroRequest com a senha já criada: só
 * pede a senha. Se ela está certa, quem diz é o servidor.
 */
export const entrarNoFinanceiroSchema = z.object({
    senha: z.string().min(1, 'Digite a senha.'),
});

/**
 * Espelho de App\Http\Requests\Financeiro\TrocarSenhaDoFinanceiroRequest (e da primeira entrada,
 * que cria a senha): de 4 a 100 caracteres, digitada duas vezes.
 */
export const senhaNovaDoFinanceiroSchema = z
    .object({
        senha: z
            .string()
            .min(1, 'Digite a senha.')
            .min(4, 'A senha precisa de pelo menos 4 caracteres.')
            .max(100, 'A senha pode ter no máximo 100 caracteres.'),
        senha_confirmation: z.string(),
    })
    .refine((dados) => dados.senha === dados.senha_confirmation, {
        message: 'As duas senhas não são iguais.',
        path: ['senha'],
    });

export type EntrarNoFinanceiroForm = z.input<typeof entrarNoFinanceiroSchema>;
export type SenhaNovaDoFinanceiroForm = z.input<
    typeof senhaNovaDoFinanceiroSchema
>;
