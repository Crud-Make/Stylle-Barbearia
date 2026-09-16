import { z } from 'zod';
import { textoObrigatorio, textoOpcional } from '@/schemas/regras';

/**
 * Espelho de App\Http\Requests\Cadastros\SalvarClienteRequest. O telefone não é conferido aqui:
 * quem o normaliza para E.164 e checa se já é de outro cliente é o servidor.
 */
export const clienteSchema = z.object({
    nome: textoObrigatorio('nome'),
    telefone: z.string().optional(),
    observacao: textoOpcional('observação', 1000),
});

export type ClienteForm = z.input<typeof clienteSchema>;
