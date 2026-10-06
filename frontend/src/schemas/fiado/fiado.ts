import { z } from 'zod';
import { centavosDoTexto } from '@/lib/reais-digitados';
import { textoOpcional } from '@/schemas/regras';

/**
 * Espelho de App\Concerns\CamposDoFiado: valor em reais como se digita ("30,00"), a data do débito
 * e a descrição opcional. "Não pode ser no futuro" fica só no servidor (depende do fuso dele).
 */
const camposDoFiado = {
    valor: z
        .string()
        .trim()
        .min(1, 'Informe quanto o cliente deve.')
        .refine((v) => centavosDoTexto(v) !== null, {
            message: 'Informe o valor em reais, como 30,00.',
            abort: true,
        })
        .refine((v) => (centavosDoTexto(v) ?? 0) > 0, {
            message: 'O valor precisa ser maior que zero.',
        }),
    data: z.string().trim().min(1, 'Informe a data do débito.'),
    descricao: textoOpcional('descrição', 255),
};

/** Espelho de App\Http\Requests\Fiado\AlterarFiadoRequest. */
export const alterarFiadoSchema = z.object(camposDoFiado);

/** Espelho de App\Http\Requests\Fiado\LancarFiadoRequest: o cliente, já cadastrado, e os campos. */
export const lancarFiadoSchema = z.object({
    chave_idempotencia: z.unknown().optional(),
    cliente_id: z.string().trim().min(1, 'Escolha o cliente que está devendo.'),
    ...camposDoFiado,
});

export type AlterarFiadoForm = z.input<typeof alterarFiadoSchema>;
export type LancarFiadoForm = z.input<typeof lancarFiadoSchema>;
