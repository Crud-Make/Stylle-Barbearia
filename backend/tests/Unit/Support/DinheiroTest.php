<?php

declare(strict_types=1);

use App\Support\Dinheiro;

covers(Dinheiro::class);

it('volta centavos para o decimal do banco, com o sinal', function (int $centavos, string $decimal) {
    expect(Dinheiro::decimal($centavos))->toBe($decimal)
        ->and(Dinheiro::centavos($decimal))->toBe($centavos);
})->with([
    [1990, '19.90'],
    [5, '0.05'],
    [0, '0.00'],
    [-150, '-1.50'],
    [123456789, '1234567.89'],
]);
