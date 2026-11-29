<?php

declare(strict_types=1);

use App\Models\User;

/*
| Props compartilhadas com toda página, no formato de App\Data\SharedPropsData — o mesmo que o
| front recebe tipado por frontend/src/types/generated.ts.
*/

it('shares only the public fields of the authenticated user', function () {
    $user = User::factory()->withTwoFactor()->create();

    // Tela aberta a qualquer usuário logado: o painel exige vínculo com um profissional (PainelPolicy).
    $response = $this->actingAs($user)->get(route('profile.edit'));

    expect($response->inertiaProps('auth.user'))->toBe([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'email_verified_at' => $user->email_verified_at?->format(DATE_ATOM),
    ]);
});

it('shares a null email_verified_at for an unverified user', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('profile.edit'));

    expect($response->inertiaProps('auth.user.email_verified_at'))->toBeNull();
});

it('shares a null user and the barbershop name with a guest', function () {
    $response = $this->get(route('home'));

    expect($response->inertiaProps('auth'))->toBe(['user' => null])
        ->and($response->inertiaProps('name'))->toBe(config('marca.nome_completo'));
});

it('opens the sidebar unless the cookie says otherwise', function (?string $cookie, bool $sidebarOpen) {
    $request = $cookie === null ? $this : $this->withUnencryptedCookie('sidebar_state', $cookie);

    $response = $request->get(route('home'));

    expect($response->inertiaProps('sidebarOpen'))->toBe($sidebarOpen);
})->with([
    'no cookie' => [null, true],
    'open' => ['true', true],
    'closed' => ['false', false],
]);

it('shares the brand chosen for this installation', function () {
    config()->set('marca', [
        'slug' => 'instinto',
        'nome' => 'Instinto',
        'nome_completo' => 'Instinto Barbearia',
        'logo_escura' => false,
        'destaque' => '#C9A65A',
        'whatsapp' => '+55 (61) 99999-8888',
    ]);

    $response = $this->get(route('home'));

    expect($response->inertiaProps('marca'))->toBe([
        'slug' => 'instinto',
        'nome' => 'Instinto',
        'nomeCompleto' => 'Instinto Barbearia',
        'logoEscura' => false,
        'destaque' => '#C9A65A',
        'whatsapp' => '5561999998888',
    ]);
});

it('shares no WhatsApp when the installation has none', function () {
    config()->set('marca.whatsapp', null);

    expect($this->get(route('home'))->inertiaProps('marca.whatsapp'))->toBeNull();
});
