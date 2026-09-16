import { z } from 'zod';
import {
    escolhaObrigatoria,
    numeroObrigatorio,
    textoObrigatorio,
} from '@/schemas/regras';
import type { CategoriaServico } from '@/types';

export const categoriasDeServico = [
    'comum',
    'extra',
    'combo',
] as const satisfies readonly CategoriaServico[];

/**
 * Espelho de App\Http\Requests\Cadastros\SalvarServicoRequest. Fica só no servidor o que depende
 * do banco (nome já usado por outro serviço).
 */
export const servicoSchema = z.object({
    nome: textoObrigatorio('nome'),
    categoria: escolhaObrigatoria('categoria', categoriasDeServico),
    preco: numeroObrigatorio('preço', {
        inteiro: false,
        min: 0,
        max: 99999999.99,
    }),
    duracao_min: numeroObrigatorio('duração', {
        inteiro: true,
        min: 1,
        max: 1440,
    }),
});

export type ServicoForm = z.input<typeof servicoSchema>;
