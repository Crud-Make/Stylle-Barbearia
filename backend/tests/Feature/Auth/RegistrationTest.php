<?php

declare(strict_types=1);

use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('new users can pick a username, saved lowercase', function () {
    $this->post(route('register.store'), [
        'name' => 'Luan',
        'usuario' => ' Luan ',
        'email' => 'luan@exemplo.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(auth()->user()?->usuario)->toBe('luan');
});
