import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { fotoEscolhida, problemaDaFoto } from '@/schemas/cadastros/foto';
import { profissionalSchema } from '@/schemas/cadastros/profissional';

/** Arquivo com o tipo informado pelo navegador e o tamanho em bytes. */
function arquivo(tipo: string, bytes = 10, nome = 'foto'): File {
    return new File([new Uint8Array(bytes)], nome, { type: tipo });
}

describe('problemaDaFoto', () => {
    it('ignores an empty file input and anything that is not a file', () => {
        expect(fotoEscolhida(arquivo('application/octet-stream', 0, ''))).toBe(
            false,
        );
        expect(problemaDaFoto(arquivo('application/octet-stream', 0, ''))).toBe(
            null,
        );
        expect(problemaDaFoto(undefined)).toBe(null);
        expect(problemaDaFoto('foto.png')).toBe(null);
    });

    it('accepts jpg, png and webp up to exactly 2 MB', () => {
        expect(problemaDaFoto(arquivo('image/jpeg'))).toBe(null);
        expect(problemaDaFoto(arquivo('image/png'))).toBe(null);
        expect(problemaDaFoto(arquivo('image/webp', 2048 * 1024))).toBe(null);
    });

    it('rejects other types with the server message, before the size', () => {
        expect(problemaDaFoto(arquivo('application/pdf'))).toBe(
            'A foto deve ser uma imagem JPG, PNG ou WebP.',
        );
        expect(problemaDaFoto(arquivo('image/gif', 3 * 1024 * 1024))).toBe(
            'A foto deve ser uma imagem JPG, PNG ou WebP.',
        );
    });

    it('rejects a photo larger than 2 MB with the server message', () => {
        expect(problemaDaFoto(arquivo('image/png', 2048 * 1024 + 1))).toBe(
            'A foto deve ter no máximo 2 MB.',
        );
    });

    it('leaves an unknown browser type for the server to check', () => {
        expect(problemaDaFoto(arquivo(''))).toBe(null);
    });
});

describe('profissionalSchema with a photo', () => {
    it('shows the photo error on the foto field together with the others', () => {
        const resultado = profissionalSchema.safeParse({
            nome: '',
            papel: 'barbeiro',
            foto: arquivo('application/pdf'),
            remover_foto: 'on',
        });

        expect(resultado.success ? {} : schemaErrors(resultado.error)).toEqual({
            nome: 'O campo nome é obrigatório.',
            foto: 'A foto deve ser uma imagem JPG, PNG ou WebP.',
        });
    });
});
