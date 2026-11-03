<?php

declare(strict_types=1);

/*
| Pagamento no link de agendamento (docs/features/link-com-pagamento.md).
|
| Desligado, o /agendar marca direto na agenda, como antes. Ligado, o horário fica guardado
| por "reserva_min" minutos esperando o Pix, gerado e confirmado pelo gateway escolhido.
*/

return [
    'no_link' => (bool) env('PAGAMENTO_NO_LINK', false),

    // "falso" gera Pix de mentira (testes e desenvolvimento). O da Appmax entra na etapa 3.
    'gateway' => env('PAGAMENTO_GATEWAY', 'falso'),

    'reserva_min' => 15,
];
