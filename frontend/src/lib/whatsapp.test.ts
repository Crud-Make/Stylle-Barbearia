import { describe, expect, it } from 'vite-plus/test';
import {
    confirmacaoParaOCliente,
    linkDoAppDoWhatsapp,
    linkDoWhatsapp,
    mensagemDeConfirmacao,
    numeroParaOWhatsapp,
} from '@/lib/whatsapp';

const agendamento = {
    cliente: 'Rafa Souza',
    barbeiro: 'Eduardo',
    data: '2026-12-05',
    hora: '14:00',
    servicos: 'Cabelo + Barba',
};

describe('mensagemDeConfirmacao', () => {
    it('traz nome, dia por extenso, hora, barbeiro e serviços', () => {
        const mensagem = mensagemDeConfirmacao(agendamento);

        expect(mensagem).toContain('Agendamento confirmado');
        expect(mensagem).toContain('Nome: Rafa Souza');
        expect(mensagem).toContain('5 de dezembro de 2026, às 14:00');
        expect(mensagem).toContain('Barbeiro: Eduardo');
        expect(mensagem).toContain('Serviços: Cabelo + Barba');
    });
});

describe('linkDoWhatsapp', () => {
    it('abre a conversa com o número e a mensagem codificada', () => {
        expect(linkDoWhatsapp('5561999998888', 'Oi + tchau\nok')).toBe(
            'https://wa.me/5561999998888?text=Oi%20%2B%20tchau%0Aok',
        );
    });
});

describe('confirmação para o cliente', () => {
    it('cumprimenta pelo primeiro nome e traz dia, hora, barbeiro e serviços', () => {
        const mensagem = confirmacaoParaOCliente({
            cliente: 'Rafa Souza',
            dia: '2026-12-05',
            hora: '14:00',
            barbeiro: 'Eduardo',
            servicos: 'Cabelo',
        });

        expect(mensagem).toContain(
            'Olá, Rafa! Seu agendamento está confirmado',
        );
        expect(mensagem).toContain('5 de dezembro de 2026, às 14:00');
        expect(mensagem).toContain('Barbeiro: Eduardo');
    });

    it('deixa o telefone só com dígitos', () => {
        expect(numeroParaOWhatsapp('+55 (61) 99999-8888')).toBe(
            '5561999998888',
        );
    });
});

describe('linkDoAppDoWhatsapp', () => {
    it('abre o aplicativo instalado com o número e a mensagem', () => {
        expect(linkDoAppDoWhatsapp('5561999998888', 'Oi\nok')).toBe(
            'whatsapp://send?phone=5561999998888&text=Oi%0Aok',
        );
    });
});
