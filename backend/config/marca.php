<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Marca da barbearia
|--------------------------------------------------------------------------
|
| Cada barbearia roda numa instalação própria (banco e publicação separados) com o mesmo código.
| MARCA escolhe qual destas marcas a instalação mostra: nome, logo, ícones e cor de destaque.
| Os arquivos ficam em public/marcas/<marca>/ (logo.png, icone.png, favicon.ico,
| apple-touch-icon.png, icone-barbeiro-192.png e icone-barbeiro-512.png).
|
| - nome: o nome curto, que compõe "<nome> Shop", "Clube <nome>" e "<nome> Barbeiro".
| - logo_escura: a arte é escura sobre transparente e precisa ser invertida no tema escuro.
| - destaque: a cor de destaque da marca, usada no tema e no app do barbeiro.
| - whatsapp: o WhatsApp da barbearia (MARCA_WHATSAPP, com DDI e DDD). Com ele, o link de
|   agendamento mostra o botão que abre a conversa com a confirmação pronta.
|
*/

$marcas = [
    'stallys' => [
        'nome' => "Stally's",
        'nome_completo' => "Stally's Barbearia",
        'logo_escura' => true,
        'destaque' => '#D4AF5A',
    ],
    'instinto' => [
        'nome' => 'Instinto',
        'nome_completo' => 'Instinto Barbearia',
        'logo_escura' => false,
        'destaque' => '#C9A65A',
    ],
];

$escolhida = (string) env('MARCA', 'stallys');

return [
    'slug' => array_key_exists($escolhida, $marcas) ? $escolhida : 'stallys',
    ...($marcas[$escolhida] ?? $marcas['stallys']),
    'whatsapp' => env('MARCA_WHATSAPP'),
];
