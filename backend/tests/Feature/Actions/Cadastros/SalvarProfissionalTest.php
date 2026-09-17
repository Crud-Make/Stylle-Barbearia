<?php

declare(strict_types=1);

use App\Actions\Cadastros\SalvarProfissional;
use App\Data\FaixaComissaoData;
use App\Data\FotoEnviadaData;
use App\Data\RegraComissaoData;
use App\Data\SalvarProfissionalData;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Exceptions\FotoNaoGravada;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

covers(SalvarProfissional::class);

/**
 * Faixas da regra do profissional como pares [a_partir_de, percentual], em ordem.
 *
 * @return list<array{int, string}>
 */
function faixasDe(Profissional $profissional): array
{
    return RegraComissaoFaixa::query()
        ->where('profissional_id', $profissional->id)
        ->orderBy('a_partir_de')
        ->get()
        ->map(fn (RegraComissaoFaixa $faixa): array => [$faixa->a_partir_de, $faixa->percentual])
        ->all();
}

/**
 * Dados de um barbeiro sem comissão, com foto nova e/ou pedido de remoção.
 */
function barbeiroComFoto(?FotoEnviadaData $foto = null, bool $removerFoto = false, int $nivel = 2): SalvarProfissionalData
{
    return new SalvarProfissionalData(
        nome: 'Neto',
        papel: Papel::Barbeiro,
        nivel: $nivel,
        fazAtendimento: true,
        ativo: true,
        comissao: null,
        foto: $foto,
        removerFoto: $removerFoto,
    );
}

/**
 * Foto como a Action a recebe. O arquivo é copiado: o temporário do fake some quando o objeto sai
 * de escopo.
 */
function fotoEnviada(string $tipo = 'png'): FotoEnviadaData
{
    $caminho = (string) tempnam(sys_get_temp_dir(), 'foto');
    file_put_contents($caminho, (string) fotoDeTeste($tipo)->get());

    return new FotoEnviadaData(caminhoTemporario: $caminho, extensao: $tipo);
}

it('stores the photo as profissionais/<uuid>.<ext> on the photos disk', function () {
    $disco = discoDeFotosFalso();

    $profissional = app(SalvarProfissional::class)->handle(barbeiroComFoto(fotoEnviada('webp')));

    expect($profissional->refresh()->foto_path)->toMatch('#^profissionais/[0-9a-f-]{36}\.webp$#');
    $disco->assertExists((string) $profissional->foto_path);
    expect($disco->allFiles())->toBe([$profissional->foto_path]);
});

it('replaces the photo and deletes the old file', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/antiga.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/antiga.png']);

    app(SalvarProfissional::class)->handle(barbeiroComFoto(fotoEnviada('jpg')), $profissional);

    expect($profissional->refresh()->foto_path)->toEndWith('.jpg')
        ->and($disco->allFiles())->toBe([$profissional->foto_path]);
});

it('keeps the current photo when no new photo nor removal is sent', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);

    app(SalvarProfissional::class)->handle(barbeiroComFoto(), $profissional);

    expect($profissional->refresh()->foto_path)->toBe('profissionais/atual.png')
        ->and($disco->allFiles())->toBe(['profissionais/atual.png']);
});

it('removes the photo and deletes the file', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);

    app(SalvarProfissional::class)->handle(barbeiroComFoto(removerFoto: true), $profissional);

    expect($profissional->refresh()->foto_path)->toBeNull()
        ->and($disco->allFiles())->toBe([]);
});

it('prefers a new photo over the removal request', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);

    app(SalvarProfissional::class)->handle(barbeiroComFoto(fotoEnviada(), removerFoto: true), $profissional);

    expect($profissional->refresh()->foto_path)->toStartWith('profissionais/')->not->toBe('profissionais/atual.png')
        ->and($disco->allFiles())->toBe([$profissional->foto_path]);
});

it('saves nothing when the photos disk refuses the file', function () {
    $disco = Mockery::mock(Filesystem::class);
    $disco->shouldReceive('putFileAs')->once()->andReturnFalse();
    Storage::set(Config::string('filesystems.fotos'), $disco);

    expect(fn () => app(SalvarProfissional::class)->handle(barbeiroComFoto(fotoEnviada())))
        ->toThrow(FotoNaoGravada::class, 'Não foi possível guardar a foto. Tente de novo.')
        ->and(Profissional::query()->count())->toBe(0);
});

it('deletes the new file and keeps the old one when saving fails', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/atual.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/atual.png']);

    // Nível 9 fere a constraint profissionais_nivel_check e derruba a transação.
    expect(fn () => app(SalvarProfissional::class)->handle(barbeiroComFoto(fotoEnviada(), nivel: 9), $profissional))
        ->toThrow(QueryException::class, 'profissionais_nivel_check')
        ->and($profissional->refresh()->foto_path)->toBe('profissionais/atual.png')
        ->and($disco->allFiles())->toBe(['profissionais/atual.png']);
});

it('creates a barber with a tiered commission rule', function () {
    $profissional = app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Eduardo',
        papel: Papel::Barbeiro,
        nivel: 3,
        fazAtendimento: true,
        ativo: true,
        comissao: new RegraComissaoData(Periodo::Mensal, [
            new FaixaComissaoData(aPartirDe: 0, percentual: '50.00'),
            new FaixaComissaoData(aPartirDe: 30, percentual: '60.00'),
        ]),
    ));

    expect($profissional->refresh())
        ->nome->toBe('Eduardo')
        ->papel->toBe(Papel::Barbeiro)
        ->nivel->toBe(3)
        ->faz_atendimento->toBeTrue()
        ->ativo->toBeTrue()
        ->and($profissional->regraComissao?->periodo)->toBe(Periodo::Mensal)
        ->and(faixasDe($profissional))->toBe([[0, '50.00'], [30, '60.00']]);
});

it('creates an owner without a commission rule', function () {
    $profissional = app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Luan',
        papel: Papel::Dono,
        nivel: null,
        fazAtendimento: true,
        ativo: true,
        comissao: null,
    ));

    expect($profissional->refresh()->nivel)->toBeNull()
        ->and(RegraComissao::query()->count())->toBe(0);
});

it('replaces the tiers of an existing rule instead of merging them', function () {
    $profissional = Profissional::factory()->create();
    RegraComissao::factory()->create(['profissional_id' => $profissional->id, 'periodo' => Periodo::Mensal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id, 'a_partir_de' => 30, 'percentual' => '60.00']);

    app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Neto',
        papel: Papel::Barbeiro,
        nivel: 1,
        fazAtendimento: true,
        ativo: true,
        comissao: new RegraComissaoData(Periodo::Semanal, [new FaixaComissaoData(aPartirDe: 0, percentual: '40.00')]),
    ), $profissional);

    expect($profissional->refresh()->regraComissao?->periodo)->toBe(Periodo::Semanal)
        ->and(faixasDe($profissional))->toBe([[0, '40.00']])
        ->and(RegraComissao::query()->count())->toBe(1);
});

it('removes the commission rule when the professional stops receiving commission', function () {
    $profissional = Profissional::factory()->create();
    RegraComissao::factory()->create(['profissional_id' => $profissional->id]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id]);

    app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: $profissional->nome,
        papel: Papel::Atendente,
        nivel: null,
        fazAtendimento: false,
        ativo: false,
        comissao: null,
    ), $profissional);

    expect($profissional->refresh())
        ->papel->toBe(Papel::Atendente)
        ->faz_atendimento->toBeFalse()
        ->ativo->toBeFalse()
        ->and(RegraComissao::query()->count())->toBe(0)
        ->and(RegraComissaoFaixa::query()->count())->toBe(0)
        ->and(Profissional::query()->count())->toBe(1);
});
