import { describe, expect, it } from 'vite-plus/test';
import { dimensoesReduzidas, nomeEmJpeg } from '@/lib/foto';

describe('foto reduzida', () => {
    it('reduz a foto do celular pelo lado maior, mantendo a proporção', () => {
        expect(dimensoesReduzidas(4032, 3024)).toEqual({
            largura: 1080,
            altura: 810,
        });
        expect(dimensoesReduzidas(3024, 4032)).toEqual({
            largura: 810,
            altura: 1080,
        });
    });

    it('não aumenta a foto que já cabe', () => {
        expect(dimensoesReduzidas(800, 600)).toEqual({
            largura: 800,
            altura: 600,
        });
    });

    it('troca a extensão por .jpg', () => {
        expect(nomeEmJpeg('IMG_1234.png')).toBe('IMG_1234.jpg');
        expect(nomeEmJpeg('perfil.eduardo.webp')).toBe('perfil.eduardo.jpg');
        expect(nomeEmJpeg('.png')).toBe('foto.jpg');
    });
});
