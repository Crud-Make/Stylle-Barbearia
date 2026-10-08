<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Barbeiros\FotoDoBarbeiroController;
use App\Http\Requests\Barbeiros\TrocarFotoRequest;
use App\Models\Profissional;
use App\Models\User;
use App\Policies\ProfissionalPolicy;
use Inertia\Testing\AssertableInertia as Assert;

covers(FotoDoBarbeiroController::class, TrocarFotoRequest::class, ProfissionalPolicy::class);

beforeEach(function () {
    $this->disco = discoDeFotosFalso();
    $this->barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $this->colega = Profissional::factory()->create(['nome' => 'Neto']);
});

it('deixa o barbeiro trocar a própria foto, e a tela mostra o botão só para quem pode', function () {
    $this->actingAs($this->barbeiro)->post(route('barbeiros.foto', $this->barbeiro->profissional), ['foto' => fotoDeTeste()])
        ->assertRedirect()
        ->assertInertiaFlash('toast.message', 'Foto atualizada.');

    $foto = $this->barbeiro->profissional->refresh()->foto_path;
    expect($foto)->toStartWith('profissionais/');
    $this->disco->assertExists((string) $foto);

    $this->actingAs($this->barbeiro)->get(route('barbeiros.show', $this->barbeiro->profissional))
        ->assertInertia(fn (Assert $page) => $page->where('podeTrocarFoto', true));
    $this->actingAs($this->barbeiro)->get(route('barbeiros.show', $this->colega))
        ->assertInertia(fn (Assert $page) => $page->where('podeTrocarFoto', false));
});

it('deixa o dono trocar a foto de qualquer barbeiro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('barbeiros.foto', $this->colega), ['foto' => fotoDeTeste('jpg')])
        ->assertRedirect();

    expect($this->colega->refresh()->foto_path)->not->toBeNull();
});

it('barra a foto do colega, o atendente e quem não é da equipe', function (Closure $quem) {
    $this->actingAs($quem($this))->post(route('barbeiros.foto', $this->colega), ['foto' => fotoDeTeste()])
        ->assertForbidden();

    expect($this->colega->refresh()->foto_path)->toBeNull();
})->with([
    'barbeiro na foto do colega' => [fn ($teste) => $teste->barbeiro],
    'atendente' => [fn () => usuarioDaEquipe(Papel::Atendente)],
    'sem vínculo' => [fn () => User::factory()->create()],
]);

it('recusa envio sem foto, com tipo errado ou grande demais', function (array $dados, string $mensagem) {
    $this->actingAs($this->barbeiro)->post(route('barbeiros.foto', $this->barbeiro->profissional), $dados)
        ->assertSessionHasErrors(['foto' => $mensagem]);
})->with([
    'sem foto' => [[], 'Escolha uma foto.'],
    'pdf' => [fn () => ['foto' => fotoDeTeste('pdf')], 'A foto deve ser uma imagem JPG, PNG ou WebP.'],
    'gif' => [fn () => ['foto' => fotoDeTeste('gif')], 'A foto deve ser uma imagem JPG, PNG ou WebP.'],
    'mais de 2 MB' => [fn () => ['foto' => fotoDeTeste('png', 2049)], 'A foto deve ter no máximo 2 MB.'],
]);
