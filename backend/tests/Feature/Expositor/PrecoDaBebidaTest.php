<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Expositor\PrecoController;
use App\Http\Requests\Expositor\AlterarPrecoDaBebidaRequest;
use App\Models\Produto;
use App\Models\User;

covers(PrecoController::class, AlterarPrecoDaBebidaRequest::class);

it('grava o preço digitado com vírgula e avisa o novo valor', function () {
    $heineken = Produto::factory()->expositor()->create(['nome' => 'Heineken', 'preco' => '10.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->patch(route('expositor.precos.update', $heineken), ['preco' => '12,5'])
        ->assertRedirect(route('expositor.index'))
        ->assertInertiaFlash('toast.message', 'Heineken agora custa R$ 12,50.');

    expect($heineken->refresh()->preco)->toBe('12.50');
});

it('recusa preço zerado, negativo ou que não é número', function (string $digitado) {
    $heineken = Produto::factory()->expositor()->create(['preco' => '10.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->from(route('expositor.index'))
        ->patch(route('expositor.precos.update', $heineken), ['preco' => $digitado])
        ->assertSessionHasErrors('preco');

    expect($heineken->refresh()->preco)->toBe('10.00');
})->with(['zero' => '0', 'negativo' => '-5', 'texto' => 'dez', 'vazio' => '']);

it('só o dono muda preço, e só de bebida do expositor', function (?Papel $papel) {
    $heineken = Produto::factory()->expositor()->create(['preco' => '10.00']);
    $user = $papel === null ? User::factory()->create() : usuarioDaEquipe($papel);

    $this->actingAs($user)->patch(route('expositor.precos.update', $heineken), ['preco' => '1,00'])->assertForbidden();

    expect($heineken->refresh()->preco)->toBe('10.00');
})->with(['atendente' => Papel::Atendente, 'barbeiro' => Papel::Barbeiro, 'fora da equipe' => null]);

it('não muda preço de produto que não é do expositor', function () {
    $pomada = Produto::factory()->create(['preco' => '30.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->patch(route('expositor.precos.update', $pomada), ['preco' => '1,00'])->assertForbidden();

    expect($pomada->refresh()->preco)->toBe('30.00');
});
