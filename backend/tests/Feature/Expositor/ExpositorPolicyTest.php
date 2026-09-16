<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Models\User;
use App\Policies\ExpositorPolicy;

covers(ExpositorPolicy::class);

it('deixa a equipe ver, dono e atendente repor e só o dono ajustar', function (?Papel $papel, bool $ver, bool $repor, bool $ajustar) {
    $user = $papel === null ? User::factory()->create() : usuarioDaEquipe($papel);
    $policy = new ExpositorPolicy;

    expect([$policy->ver($user), $policy->repor($user), $policy->ajustar($user)])->toBe([$ver, $repor, $ajustar]);
})->with([
    'dono' => [Papel::Dono, true, true, true],
    'atendente' => [Papel::Atendente, true, true, false],
    'barbeiro' => [Papel::Barbeiro, true, false, false],
    'fora da equipe' => [null, false, false, false],
]);
