<?php

declare(strict_types=1);

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('profile.edit'));

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

// As mensagens são o contrato espelhado pelo schema Zod do front
// (frontend/src/schemas/settings/profile.ts): mudou aqui, muda lá.
test('profile information is rejected with the messages mirrored by the front-end schema', function (array $input, array $errors) {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.update'), $input);

    $response
        ->assertSessionHasErrors($errors)
        ->assertRedirect(route('profile.edit'));
})->with([
    'blank fields' => [
        ['name' => '   ', 'email' => ''],
        ['name' => 'O campo nome é obrigatório.', 'email' => 'O campo e-mail é obrigatório.'],
    ],
    'too long' => [
        ['name' => str_repeat('a', 256), 'email' => str_repeat('a', 250).'@b.com'],
        [
            'name' => 'O campo nome não pode ter mais de 255 caracteres.',
            'email' => 'O campo e-mail não pode ter mais de 255 caracteres.',
        ],
    ],
    'malformed email' => [
        ['name' => 'Stally', 'email' => 'stallys.com.br'],
        ['email' => 'O campo e-mail deve ser um endereço de e-mail válido.'],
    ],
    'username too short' => [
        ['name' => 'Luan', 'email' => 'luan@exemplo.com', 'usuario' => 'lu'],
        ['usuario' => 'O campo usuário deve ter pelo menos 3 caracteres.'],
    ],
    'username too long' => [
        ['name' => 'Luan', 'email' => 'luan@exemplo.com', 'usuario' => str_repeat('a', 31)],
        ['usuario' => 'O campo usuário não pode ter mais de 30 caracteres.'],
    ],
    'username with a space or accent' => [
        ['name' => 'Luan', 'email' => 'luan@exemplo.com', 'usuario' => 'joão silva'],
        ['usuario' => 'Use só letras minúsculas, números, ponto ou sublinhado, sem espaço.'],
    ],
]);

test('the username is saved lowercase and a blank one is cleared', function (string $digitado, ?string $salvo) {
    $user = User::factory()->create(['usuario' => 'antigo']);

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => $user->name, 'email' => $user->email, 'usuario' => $digitado])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->usuario)->toBe($salvo);
})->with([
    'mixed case' => [' Luan.Barber ', 'luan.barber'],
    'blank' => ['  ', null],
]);

test('a username already used by another account is rejected by the server only', function () {
    User::factory()->create(['usuario' => 'luan']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.update'), ['name' => 'Outro', 'email' => $user->email, 'usuario' => 'luan'])
        ->assertSessionHasErrors(['usuario' => 'Este usuário já está em uso.']);
});

test('profile email already used by another account is rejected by the server only', function () {
    $other = User::factory()->create();
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.update'), ['name' => 'Stally', 'email' => $other->email])
        ->assertSessionHasErrors(['email' => 'Este e-mail já está em uso.']);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect($user->fresh())->toBeNull();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrors('password')
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh())->not->toBeNull();
});
