import { z } from 'zod';
import { categoriasDeCorte } from '@/lib/cardapio';
import { problemaDaFoto } from '@/schemas/cadastros/foto';
import {
    escolhaObrigatoria,
    textoObrigatorio,
    textoOpcional,
} from '@/schemas/regras';

const dadosDoEstiloSchema = z.object({
    nome: textoObrigatorio('nome', 80),
    descricao: textoOpcional('descrição', 300),
    categoria: escolhaObrigatoria('categoria', categoriasDeCorte),
    servico_id: z.string().min(1, 'O campo serviço é obrigatório.'),
});

/**
 * Espelho de App\Http\Requests\Cardapio\SalvarEstiloDeCorteRequest, com as mesmas regras de foto
 * da equipe (./cadastros/foto.ts). Fica só no servidor o que depende do banco (nome já usado,
 * serviço inativo).
 */
export const estiloDeCorteSchema = z
    .object({
        nome: z.unknown().optional(),
        descricao: z.unknown().optional(),
        categoria: z.unknown().optional(),
        servico_id: z.unknown().optional(),
        foto: z.unknown().optional(),
        remover_foto: z.unknown().optional(),
        ativo: z.unknown().optional(),
    })
    .superRefine((dados, contexto) => {
        const resultado = dadosDoEstiloSchema.safeParse(dados);
        const foto = problemaDaFoto(dados.foto);

        for (const problema of resultado.error?.issues ?? []) {
            contexto.addIssue({
                code: 'custom',
                path: problema.path,
                message: problema.message,
            });
        }

        if (foto !== null) {
            contexto.addIssue({
                code: 'custom',
                path: ['foto'],
                message: foto,
            });
        }
    });

export type EstiloDeCorteForm = z.input<typeof estiloDeCorteSchema>;
