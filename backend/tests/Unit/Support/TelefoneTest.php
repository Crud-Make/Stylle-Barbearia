<?php

declare(strict_types=1);

use App\Support\Telefone;

covers(Telefone::class);

it('normalizes brazilian numbers typed in any format to E.164', function (string $digitado, string $esperado) {
    expect(Telefone::normalizar($digitado))->toBe($esperado);
})->with([
    'mobile with mask' => ['(61) 99999-8888', '+5561999998888'],
    'landline with mask' => ['(61) 3333-4444', '+556133334444'],
    'only digits' => ['61999998888', '+5561999998888'],
    'trunk prefix zero' => ['061 99999-8888', '+5561999998888'],
    'country code without plus' => ['55 61 99999-8888', '+5561999998888'],
    'already E.164' => ['+5561999998888', '+5561999998888'],
    'foreign number with plus' => ['+1 (415) 555-2671', '+14155552671'],
]);

it('returns null when the number cannot be normalized', function (string $digitado) {
    expect(Telefone::normalizar($digitado))->toBeNull();
})->with([
    'too short' => ['9999-8888'],
    'too long without plus' => ['1234567890123456'],
    'plus with too few digits' => ['+55 61'],
    'letters only' => ['sem telefone'],
    'blank' => ['   '],
]);
