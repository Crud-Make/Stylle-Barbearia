import { z } from 'zod';
import { atMostCharacters } from '@/schemas/regras';

/**
 * Espelho de App\Http\Requests\Settings\ProfileUpdateRequest
 * (App\Concerns\ProfileValidationRules): name e email obrigatórios, até 255 caracteres; usuario
 * opcional, de 3 a 30 caracteres minúsculos (o servidor tira espaço e maiúscula antes de validar).
 *
 * O servidor segue como fonte da verdade. Fica só lá o que o cliente não sabe decidir (e-mail
 * já usado por outra conta). O formato do e-mail aqui é propositalmente frouxo, para nunca
 * recusar um endereço que a regra `email` do Laravel aceitaria. As mensagens são as do
 * Laravel (lang/pt_BR/validation.php), para o usuário ver o mesmo texto venha o erro de onde vier.
 */
export const profileUpdateSchema = z.object({
    name: z
        .string()
        .trim()
        .min(1, 'O campo nome é obrigatório.')
        .refine(atMostCharacters(255), {
            message: 'O campo nome não pode ter mais de 255 caracteres.',
            abort: true,
        }),
    usuario: z
        .string()
        .trim()
        .toLowerCase()
        .refine((v) => v === '' || v.length >= 3, {
            message: 'O campo usuário deve ter pelo menos 3 caracteres.',
            abort: true,
        })
        .refine(atMostCharacters(30), {
            message: 'O campo usuário não pode ter mais de 30 caracteres.',
            abort: true,
        })
        .refine((v) => /^[a-z0-9._]*$/.test(v), {
            message:
                'Use só letras minúsculas, números, ponto ou sublinhado, sem espaço.',
        })
        .optional(),
    email: z
        .string()
        .trim()
        .min(1, 'O campo e-mail é obrigatório.')
        .refine(atMostCharacters(255), {
            message: 'O campo e-mail não pode ter mais de 255 caracteres.',
            abort: true,
        })
        .regex(
            /^[^\s@]+@[^\s@]+$/,
            'O campo e-mail deve ser um endereço de e-mail válido.',
        ),
});

export type ProfileUpdateForm = z.input<typeof profileUpdateSchema>;
