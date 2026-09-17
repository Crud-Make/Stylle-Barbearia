<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Cadastros\ProfissionalController;
use App\Http\Requests\Cadastros\SalvarProfissionalRequest;
use App\Models\Profissional;
use App\Policies\ProfissionalPolicy;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

covers(ProfissionalController::class, SalvarProfissionalRequest::class, ProfissionalPolicy::class);

/*
|--------------------------------------------------------------------------
| Foto de perfil da equipe pela tela Equipe
|--------------------------------------------------------------------------
|
| Upload no cadastro e na edição, remoção, validação (jpg, png ou webp até 2 MB) e permissão.
| As regras de disco (apagar a antiga, rollback) estão no teste da Action SalvarProfissional.
|
*/

/**
 * @param  array<string, mixed>  $sobrescrever
 * @return array<string, mixed>
 */
function barbeiroDoFormulario(array $sobrescrever = []): array
{
    return ['nome' => 'Neto', 'papel' => 'barbeiro', 'nivel' => '2', 'faz_atendimento' => '1', 'ativo' => '1', ...$sobrescrever];
}

it('creates a professional with a photo and shows its URL on the team list', function () {
    $disco = discoDeFotosFalso();
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->post(route('profissionais.store'), barbeiroDoFormulario(['foto' => fotoDeTeste('jpg')]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profissionais.index'));

    $neto = Profissional::query()->where('nome', 'Neto')->sole();
    $disco->assertExists((string) $neto->foto_path);
    expect($neto->foto_path)->toMatch('#^profissionais/[0-9a-f-]{36}\.jpg$#');

    $this->actingAs($dono)
        ->get(route('profissionais.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('profissionais', fn ($lista) => collect($lista)->firstWhere('nome', 'Neto')['foto_url'] === $disco->url((string) $neto->foto_path)));
});

it('replaces the photo on edit and exposes the URL to the form', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/antiga.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/antiga.png']);
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('profissionais.edit', $profissional))
        ->assertInertia(fn (Assert $page) => $page
            ->where('profissional.foto_url', $disco->url('profissionais/antiga.png')));

    $this->actingAs($dono)
        ->put(route('profissionais.update', $profissional), barbeiroDoFormulario(['foto' => fotoDeTeste('webp')]))
        ->assertSessionHasNoErrors();

    expect($profissional->refresh()->foto_path)->toEndWith('.webp')
        ->and($disco->allFiles())->toBe([$profissional->foto_path]);
});

it('removes the photo on edit and deletes the file', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);

    $this->actingAs(usuarioDaEquipe())
        ->put(route('profissionais.update', $profissional), barbeiroDoFormulario(['remover_foto' => '1']))
        ->assertSessionHasNoErrors();

    expect($profissional->refresh()->foto_path)->toBeNull()
        ->and($disco->allFiles())->toBe([]);
});

it('shows null as the photo URL of a professional without photo', function () {
    discoDeFotosFalso();

    $this->actingAs(usuarioDaEquipe())
        ->get(route('profissionais.index'))
        ->assertInertia(fn (Assert $page) => $page->where('profissionais.0.foto_url', null));
});

// As mensagens são o contrato espelhado pelo schema Zod do front
// (frontend/src/schemas/cadastros/foto.ts): mudou aqui, muda lá.
it('rejects a file that is not a jpg, png or webp image up to 2 MB', function (string $tipo, ?int $kilobytes, string $mensagem) {
    $disco = discoDeFotosFalso();

    $this->actingAs(usuarioDaEquipe())
        ->from(route('profissionais.create'))
        ->post(route('profissionais.store'), barbeiroDoFormulario(['foto' => fotoDeTeste($tipo, $kilobytes)]))
        ->assertSessionHasErrors(['foto' => $mensagem])
        ->assertRedirect(route('profissionais.create'));

    expect(Profissional::query()->where('nome', 'Neto')->exists())->toBeFalse()
        ->and($disco->allFiles())->toBe([]);
})->with([
    'pdf' => ['pdf', null, 'A foto deve ser uma imagem JPG, PNG ou WebP.'],
    'gif' => ['gif', null, 'A foto deve ser uma imagem JPG, PNG ou WebP.'],
    'larger than 2 MB' => ['png', 2049, 'A foto deve ter no máximo 2 MB.'],
]);

it('accepts a photo of exactly 2 MB', function () {
    discoDeFotosFalso();

    $this->actingAs(usuarioDaEquipe())
        ->post(route('profissionais.store'), barbeiroDoFormulario(['foto' => fotoDeTeste('png', 2048)]))
        ->assertSessionHasNoErrors();

    expect(Profissional::query()->where('nome', 'Neto')->sole()->foto_path)->toEndWith('.png');
});

it('shows the disk failure as an error of the photo field', function () {
    $disco = Mockery::mock(Filesystem::class);
    $disco->shouldReceive('putFileAs')->once()->andReturnFalse();
    Storage::set(Config::string('filesystems.fotos'), $disco);

    $this->actingAs(usuarioDaEquipe())
        ->from(route('profissionais.create'))
        ->post(route('profissionais.store'), barbeiroDoFormulario(['foto' => fotoDeTeste()]))
        ->assertSessionHasErrors(['foto' => 'Não foi possível guardar a foto. Tente de novo.'])
        ->assertRedirect(route('profissionais.create'));
});

it('forbids non-owners from changing or removing a photo', function (Papel $papel) {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);
    $user = usuarioDaEquipe($papel);

    $this->actingAs($user)
        ->put(route('profissionais.update', $profissional), barbeiroDoFormulario(['foto' => fotoDeTeste()]))
        ->assertForbidden();
    $this->actingAs($user)
        ->put(route('profissionais.update', $profissional), barbeiroDoFormulario(['remover_foto' => '1']))
        ->assertForbidden();
    $this->actingAs($user)
        ->post(route('profissionais.store'), barbeiroDoFormulario(['foto' => fotoDeTeste()]))
        ->assertForbidden();

    expect($profissional->refresh()->foto_path)->toBe('profissionais/atual.png')
        ->and($disco->allFiles())->toBe(['profissionais/atual.png']);
})->with([Papel::Atendente, Papel::Barbeiro]);
