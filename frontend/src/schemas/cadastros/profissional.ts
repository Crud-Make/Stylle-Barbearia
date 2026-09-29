import { z } from 'zod';
import {
    escolhaObrigatoria,
    marcado,
    numeroObrigatorio,
    pareceInteiro,
    textoObrigatorio,
} from '@/schemas/regras';
import { centavosDoTexto } from '@/lib/reais-digitados';
import { problemaDaFoto } from '@/schemas/cadastros/foto';
import type { Papel, Periodo } from '@/types';

export const papeis = [
    'dono',
    'atendente',
    'barbeiro',
] as const satisfies readonly Papel[];

export const periodos = [
    'semanal',
    'mensal',
] as const satisfies readonly Periodo[];

const faixaSchema = z.object({
    a_partir_de: numeroObrigatorio('a partir de', {
        inteiro: true,
        min: 0,
        max: 100000,
    }),
    percentual: numeroObrigatorio('percentual', {
        inteiro: false,
        min: 0,
        max: 100,
    }),
});

const comissaoSchema = z.object({
    periodo: escolhaObrigatoria('período', periodos),
    faixas: z
        .array(faixaSchema, { error: 'O campo faixas é obrigatório.' })
        .min(1, 'O campo faixas é obrigatório.')
        .superRefine((faixas, contexto) => {
            const inicios = faixas.map((faixa) => Number(faixa.a_partir_de));

            if (inicios[0] !== 0) {
                contexto.addIssue({
                    code: 'custom',
                    message: 'A primeira faixa deve começar em 0 atendimentos.',
                });

                return;
            }

            if (
                inicios.some((inicio, i) => i > 0 && inicio <= inicios[i - 1])
            ) {
                contexto.addIssue({
                    code: 'custom',
                    message:
                        'Cada faixa deve começar em mais atendimentos que a anterior.',
                });
            }
        }),
});

const dadosSchema = z.object({
    nome: textoObrigatorio('nome'),
    papel: escolhaObrigatoria('papel', papeis),
    nivel: z
        .string()
        .trim()
        .refine((nivel) => nivel === '' || pareceInteiro(nivel), {
            message: 'O campo nível deve ser um número inteiro.',
            abort: true,
        })
        .refine((nivel) => nivel === '' || Number(nivel) >= 1, {
            message: 'O campo nível deve ser pelo menos 1.',
            abort: true,
        })
        .refine((nivel) => nivel === '' || Number(nivel) <= 3, {
            message: 'O campo nível não pode ser maior que 3.',
        })
        .optional(),
});

/** Salário fixo por mês: em branco (sem salário) ou reais maiores que zero, até 99.999,99. */
export function problemaDoSalario(valor: unknown): string | null {
    const texto = typeof valor === 'string' ? valor.trim() : '';

    if (texto === '') {
        return null;
    }

    const centavos = centavosDoTexto(texto);

    if (centavos === null) {
        return 'Informe o salário em reais, como 600,00.';
    }

    if (centavos <= 0) {
        return 'O salário deve ser maior que zero. Sem salário fixo, deixe em branco.';
    }

    return centavos > 9999999
        ? 'O salário pode ser no máximo R$ 99.999,99.'
        : null;
}

/** Repete no schema de fora os problemas de um schema interno, com o mesmo caminho. */
function repassar(
    resultado: z.ZodSafeParseResult<unknown>,
    contexto: z.RefinementCtx,
): void {
    for (const issue of resultado.error?.issues ?? []) {
        contexto.addIssue({
            code: 'custom',
            path: issue.path,
            message: issue.message,
        });
    }
}

/**
 * Espelho de App\Http\Requests\Cadastros\SalvarProfissionalRequest (com o salário fixo, a regra
 * App\Rules\FaixasDeComissao e as regras da foto, em ./foto.ts). Sem "recebe_comissao" marcado,
 * período e faixas não são conferidos, como o exclude_unless do servidor. Dados, foto e comissão
 * são conferidos juntos, para mostrar todos os erros de uma vez, como o servidor.
 */
export const profissionalSchema = z
    .object({
        nome: z.unknown().optional(),
        papel: z.unknown().optional(),
        nivel: z.unknown().optional(),
        faz_atendimento: z.unknown().optional(),
        ativo: z.unknown().optional(),
        recebe_comissao: z.unknown().optional(),
        salario_fixo: z.unknown().optional(),
        periodo: z.unknown().optional(),
        faixas: z.unknown().optional(),
        foto: z.unknown().optional(),
        remover_foto: z.unknown().optional(),
    })
    .superRefine((dados, contexto) => {
        repassar(dadosSchema.safeParse(dados), contexto);

        const salario = problemaDoSalario(dados.salario_fixo);

        if (salario !== null) {
            contexto.addIssue({
                code: 'custom',
                path: ['salario_fixo'],
                message: salario,
            });
        }

        const foto = problemaDaFoto(dados.foto);

        if (foto !== null) {
            contexto.addIssue({
                code: 'custom',
                path: ['foto'],
                message: foto,
            });
        }

        if (marcado(dados.recebe_comissao)) {
            repassar(
                comissaoSchema.safeParse({
                    periodo: dados.periodo ?? '',
                    faixas: dados.faixas,
                }),
                contexto,
            );
        }
    });
