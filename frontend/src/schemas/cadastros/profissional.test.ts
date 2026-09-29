import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { profissionalSchema } from '@/schemas/cadastros/profissional';

function errorsFor(input: unknown): Record<string, string> {
    const result = profissionalSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

const eduardo = {
    nome: 'Eduardo',
    papel: 'barbeiro',
    nivel: '3',
    recebe_comissao: '1',
    periodo: 'mensal',
    faixas: [
        { a_partir_de: '0', percentual: '50' },
        { a_partir_de: '30', percentual: '60' },
    ],
};

describe('profissionalSchema', () => {
    it('accepts a barber with tiered commission', () => {
        expect(errorsFor(eduardo)).toEqual({});
    });

    it('ignores period and tiers when commission is unchecked', () => {
        expect(
            errorsFor({
                nome: 'Ariele',
                papel: 'atendente',
                nivel: '',
                periodo: 'anual',
                faixas: [{ a_partir_de: '5', percentual: '200' }],
            }),
        ).toEqual({});
    });

    it('requires the fields, with the server messages', () => {
        expect(
            errorsFor({ nome: '', papel: '', recebe_comissao: '1' }),
        ).toEqual({
            nome: 'O campo nome é obrigatório.',
            papel: 'O campo papel é obrigatório.',
            periodo: 'O campo período é obrigatório.',
            faixas: 'O campo faixas é obrigatório.',
        });
    });

    it('rejects invalid choices like the server', () => {
        expect(
            errorsFor({
                ...eduardo,
                papel: 'gerente',
                nivel: '4',
                periodo: 'anual',
            }),
        ).toEqual({
            papel: 'O valor selecionado para papel é inválido.',
            nivel: 'O campo nível não pode ser maior que 3.',
            periodo: 'O valor selecionado para período é inválido.',
        });
    });

    it('checks each tier value with its dotted path', () => {
        expect(
            errorsFor({
                ...eduardo,
                faixas: [{ a_partir_de: '', percentual: '100.5' }],
            }),
        ).toEqual({
            'faixas.0.a_partir_de': 'O campo a partir de é obrigatório.',
            'faixas.0.percentual':
                'O campo percentual não pode ser maior que 100.',
        });
    });

    it('requires the first tier at zero and increasing tiers', () => {
        expect(
            errorsFor({
                ...eduardo,
                faixas: [{ a_partir_de: '10', percentual: '40' }],
            }),
        ).toEqual({
            faixas: 'A primeira faixa deve começar em 0 atendimentos.',
        });
        expect(
            errorsFor({
                ...eduardo,
                faixas: [
                    { a_partir_de: '0', percentual: '50' },
                    { a_partir_de: '30', percentual: '60' },
                    { a_partir_de: '30', percentual: '70' },
                ],
            }),
        ).toEqual({
            faixas: 'Cada faixa deve começar em mais atendimentos que a anterior.',
        });
    });

    it('aceita salário fixo em reais ou em branco, com as mensagens do servidor', () => {
        const ariele = { nome: 'Ariele', papel: 'atendente' };

        expect(errorsFor({ ...ariele, salario_fixo: '600,00' })).toEqual({});
        expect(errorsFor({ ...ariele, salario_fixo: '' })).toEqual({});
        expect(errorsFor({ ...ariele, salario_fixo: 'seiscentos' })).toEqual({
            salario_fixo: 'Informe o salário em reais, como 600,00.',
        });
        expect(errorsFor({ ...ariele, salario_fixo: '0' })).toEqual({
            salario_fixo:
                'O salário deve ser maior que zero. Sem salário fixo, deixe em branco.',
        });
        expect(errorsFor({ ...ariele, salario_fixo: '100000,00' })).toEqual({
            salario_fixo: 'O salário pode ser no máximo R$ 99.999,99.',
        });
    });
});
