<?php

declare(strict_types=1);

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    // Desde o painel do dia, só quem é da equipe entra (PainelPolicy); User solto recebe 403.
    $this->actingAs(usuarioDaEquipe());

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});
