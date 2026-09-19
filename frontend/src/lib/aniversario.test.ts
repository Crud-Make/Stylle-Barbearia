import { describe, expect, it } from 'vite-plus/test';
import {
    diasDoMes,
    juntarAniversario,
    MESES,
    separarAniversario,
} from '@/lib/aniversario';

describe('aniversário', () => {
    it('lista os doze meses com o número de dois dígitos', () => {
        expect(MESES).toHaveLength(12);
        expect(MESES[8]).toEqual({ valor: '09', nome: 'Setembro' });
    });

    it('limita os dias pelo mês, com 29 em fevereiro', () => {
        expect(diasDoMes('02')).toBe(29);
        expect(diasDoMes('04')).toBe(30);
        expect(diasDoMes('12')).toBe(31);
        expect(diasDoMes('')).toBe(31);
    });

    it('separa o aniversário que o servidor devolve', () => {
        expect(separarAniversario('22/09/1995')).toEqual({
            dia: '22',
            mes: '09',
            ano: '1995',
        });
        expect(separarAniversario('22/09')).toEqual({
            dia: '22',
            mes: '09',
            ano: '',
        });
        expect(separarAniversario(null)).toEqual({ dia: '', mes: '', ano: '' });
    });

    it('junta para o servidor, com o ano só quando tem 4 dígitos', () => {
        expect(juntarAniversario({ dia: '22', mes: '09', ano: '' })).toBe(
            '22/09',
        );
        expect(juntarAniversario({ dia: '22', mes: '09', ano: '1995' })).toBe(
            '22/09/1995',
        );
        expect(juntarAniversario({ dia: '22', mes: '09', ano: '19' })).toBe(
            '22/09',
        );
        expect(juntarAniversario({ dia: '', mes: '09', ano: '' })).toBe('');
    });
});
