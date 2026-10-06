<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Meio de pagamento aceito no caixa.
 */
enum FormaPagamento: string
{
    case Pix = 'pix';
    case Dinheiro = 'dinheiro';
    case Cartao = 'cartao';
    /** Só no atendimento: o serviço conta, o dinheiro fica a receber (docs/negocio.md, 27/09). */
    case Fiado = 'fiado';

    /**
     * Formas em que o dinheiro entra na hora: tudo menos o fiado. É a lista da loja, do combo, do
     * expositor, das saídas e do "Recebi" do fiado.
     *
     * @return list<self>
     */
    public static function queEntramNoCaixa(): array
    {
        return [self::Pix, self::Dinheiro, self::Cartao];
    }

    /** Como se fala o pagamento no aviso: "no Pix", "em dinheiro". */
    public function comoPagou(): string
    {
        return match ($this) {
            self::Pix => 'no Pix',
            self::Dinheiro => 'em dinheiro',
            self::Cartao => 'no cartão',
            self::Fiado => 'como inadimplente',
        };
    }
}
