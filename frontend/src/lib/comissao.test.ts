import { describe, expect, it } from 'vite-plus/test';
import { comoGanha, periodoDaComissao, resumoDaComissao } from '@/lib/comissao';
import type { ProfissionalData } from '@/types';

describe('resumoDaComissao', () => {
    it('shows a fixed commission as a single percentage', () => {
        expect(
            resumoDaComissao({
                periodo: 'semanal',
                faixas: [{ a_partir_de: 0, percentual: '40.00' }],
            }),
        ).toBe('40%');
    });

    it('shows each tier after the first with its starting count', () => {
        expect(
            resumoDaComissao({
                periodo: 'mensal',
                faixas: [
                    { a_partir_de: 0, percentual: '50.00' },
                    { a_partir_de: 30, percentual: '60.00' },
                ],
            }),
        ).toBe('50%, 60% a partir de 30');
    });
});

describe('periodoDaComissao', () => {
    it('names the period in lower case', () => {
        expect(periodoDaComissao({ periodo: 'mensal', faixas: [] })).toBe(
            'mensal',
        );
    });
});

describe('comoGanha', () => {
    const base: ProfissionalData = {
        id: '1',
        nome: 'Ariele',
        papel: 'atendente',
        nivel: null,
        faz_atendimento: false,
        ativo: true,
        comissao: null,
        foto_url: null,
        acesso: null,
        salario_fixo: null,
    };

    it('diz a porcentagem dos serviços e o salário fixo de cada um', () => {
        expect(
            comoGanha({
                ...base,
                comissao: {
                    periodo: 'mensal',
                    faixas: [{ a_partir_de: 0, percentual: '70.00' }],
                },
            }),
        ).toEqual(['70% dos serviços (mensal)']);
        expect(
            comoGanha({ ...base, salario_fixo: '600.00' })[0]?.replace(
                /\s/g,
                ' ',
            ),
        ).toBe('Salário fixo de R$ 600,00 por mês');
    });

    it('fica vazio para quem não ganha comissão nem salário', () => {
        expect(comoGanha(base)).toEqual([]);
    });
});
