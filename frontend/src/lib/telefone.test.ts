import { describe, expect, it } from 'vite-plus/test';
import {
    clientePeloTelefone,
    mesmoTelefone,
    telefoneContem,
    telefoneE164,
} from '@/lib/telefone';

const joao = { nome: 'João', telefone: '+5561999998888' };
const outroJoao = { nome: 'João', telefone: '+5561988887777' };
const semTelefone = { nome: 'João', telefone: null };

describe('telefone', () => {
    it('reads the number the way the server stores it', () => {
        expect(telefoneE164('(61) 99999-8888')).toBe('+5561999998888');
        expect(telefoneE164('061 99999 8888')).toBe('+5561999998888');
        expect(telefoneE164('55 61 99999-8888')).toBe('+5561999998888');
        expect(telefoneE164('+55 (61) 99999-8888')).toBe('+5561999998888');
        expect(telefoneE164('6133334444')).toBe('+556133334444');
        expect(telefoneE164('+1 415 555 2671')).toBe('+14155552671');
        expect(telefoneE164('99999-8888')).toBeNull();
        expect(telefoneE164('João')).toBeNull();
    });

    it('recognizes the same phone in any format, with or without the extra 9', () => {
        expect(mesmoTelefone(joao.telefone, '61 99999 8888')).toBe(true);
        expect(mesmoTelefone(joao.telefone, '(61) 9999-8888')).toBe(true);
        expect(mesmoTelefone(joao.telefone, '+55 61 999998888')).toBe(true);
        expect(mesmoTelefone(joao.telefone, '61 98888 7777')).toBe(false);
        expect(mesmoTelefone(joao.telefone, '99999-8888')).toBe(false);
    });

    it('finds a piece of the phone ignoring mask, leading zero and country code', () => {
        expect(telefoneContem(joao.telefone, '8888')).toBe(true);
        expect(telefoneContem(joao.telefone, '061 99999')).toBe(true);
        expect(telefoneContem(joao.telefone, '55 61 99999 8888')).toBe(true);
        expect(telefoneContem(joao.telefone, '6199998888')).toBe(true);
        expect(telefoneContem(joao.telefone, '7777')).toBe(false);
        expect(telefoneContem(joao.telefone, '88', 3)).toBe(false);
        expect(telefoneContem(joao.telefone, 'João')).toBe(false);
    });

    it('picks the only client with the typed number, telling apart two with the same name', () => {
        const clientes = [joao, outroJoao, semTelefone];

        expect(clientePeloTelefone(clientes, '(61) 98888-7777')).toBe(
            outroJoao,
        );
        expect(clientePeloTelefone(clientes, '61 99999 8888')).toBe(joao);
        expect(clientePeloTelefone(clientes, '8888')).toBeNull();
        expect(clientePeloTelefone(clientes, '(61) 97777-6666')).toBeNull();
        expect(clientePeloTelefone([joao, { ...joao }], joao.telefone)).toBe(
            null,
        );
    });
});
