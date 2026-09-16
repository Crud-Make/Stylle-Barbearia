import { z } from 'zod';

/**
 * Tamanho como o `max` do Laravel conta para strings (mb_strlen, em code points), e não como o
 * `.length` do JavaScript, que conta um emoji como dois.
 */
const atMostCharacters = (limit: number) => (value: string) =>
    Array.from(value).length <= limit;

/**
 * Espelho de App\Http\Requests\Settings\ProfileUpdateRequest
 * (App\Concerns\ProfileValidationRules): name e email obrigatórios, até 255 caracteres.
 *
 * O servidor segue como fonte da verdade. Fica só lá o que o cliente não sabe decidir (e-mail
 * já usado por outra conta). O formato do e-mail aqui é propositalmente frouxo, para nunca
 * recusar um endereço que a regra `email` do Laravel aceitaria. As mensagens são as do
 * Laravel (locale en), para o usuário ver o mesmo texto venha o erro de onde vier.
 */
export const profileUpdateSchema = z.object({
    name: z
        .string()
        .trim()
        .min(1, 'The name field is required.')
        .refine(atMostCharacters(255), {
            message: 'The name field must not be greater than 255 characters.',
            abort: true,
        }),
    email: z
        .string()
        .trim()
        .min(1, 'The email field is required.')
        .refine(atMostCharacters(255), {
            message: 'The email field must not be greater than 255 characters.',
            abort: true,
        })
        .regex(
            /^[^\s@]+@[^\s@]+$/,
            'The email field must be a valid email address.',
        ),
});

export type ProfileUpdateForm = z.input<typeof profileUpdateSchema>;
