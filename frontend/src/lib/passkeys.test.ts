import { describe, expect, it } from 'vite-plus/test';
import { mensagemDeErroDaChave } from '@/lib/passkeys';

function erro(name: string, message = 'in English'): Error {
    const instancia = new Error(message);
    instancia.name = name;

    return instancia;
}

describe('mensagemDeErroDaChave', () => {
    it('has no message without an error', () => {
        expect(mensagemDeErroDaChave(null)).toBeNull();
    });

    it('translates the errors the passkeys package knows', () => {
        expect(mensagemDeErroDaChave(erro('UserCancelledError'))).toBe(
            'A operação com a chave de acesso foi cancelada.',
        );
    });

    it('keeps the server message and replaces the generic request failure', () => {
        expect(
            mensagemDeErroDaChave(erro('Error', 'O campo nome é obrigatório.')),
        ).toBe('O campo nome é obrigatório.');
        expect(
            mensagemDeErroDaChave(
                erro('Error', 'Request failed with status 500'),
            ),
        ).toBe('Não foi possível concluir a operação com a chave de acesso.');
    });
});
