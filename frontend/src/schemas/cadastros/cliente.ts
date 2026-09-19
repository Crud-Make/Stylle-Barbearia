import { z } from 'zod';
import { textoObrigatorio, textoOpcional } from '@/schemas/regras';

/** Mesma mensagem da regra App\Rules\AniversarioValido. */
export const mensagemDeAniversario =
    'Informe o aniversário como 22/09 ou 22/09/1995.';

/**
 * Aniversário opcional no formato que o servidor lê ("22/09", "22/09/1995"). Se a data existe
 * (31/04, 29/02/2023) só o servidor confere.
 */
export const aniversarioOpcional = z
    .string()
    .optional()
    .refine(
        (valor) =>
            valor === undefined ||
            valor.trim() === '' ||
            /^\s*\d{1,2}[/.-]\d{1,2}(?:[/.-]\d{4})?\s*$/.test(valor),
        mensagemDeAniversario,
    );

/**
 * Espelho de App\Http\Requests\Cadastros\SalvarClienteRequest. O telefone não é conferido aqui:
 * quem o normaliza para E.164 e checa se já é de outro cliente é o servidor.
 */
export const clienteSchema = z.object({
    nome: textoObrigatorio('nome'),
    telefone: z.string().optional(),
    aniversario: aniversarioOpcional,
    observacao: textoOpcional('observação', 1000),
});

export type ClienteForm = z.input<typeof clienteSchema>;
