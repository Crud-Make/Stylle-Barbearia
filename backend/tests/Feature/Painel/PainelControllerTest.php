<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\Periodo;
use App\Http\Controllers\Painel\PainelController;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Meta;
use App\Models\Profissional;
use App\Models\User;
use App\Models\Venda;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

/*
|--------------------------------------------------------------------------
| Painel do dia: rota, props por papel e forma do controller (PD-10 a PD-13, PD-15)
|--------------------------------------------------------------------------
|
| O movimento de 16/09/2026 é sempre o mesmo: Eduardo (com meta) e Neto (sem meta) fecham um
| atendimento cada, Eduardo vende um produto e a barbearia tem meta mensal. O que muda entre os
| testes é quem está logado.
|
*/

/**
 * Quem abre o painel. O profissional do login não atende, senão entraria nos cartões junto com a
 * equipe do dia; o dono que corta tem teste próprio na Query (PD-06).
 */
function quemAbreOPainel(Papel $papel): User
{
    $user = User::factory()->create();

    Profissional::factory()->for($user)->create(['papel' => $papel, 'faz_atendimento' => false]);

    return $user;
}

/**
 * Equipe e movimento de 16/09/2026. O usuário do Neto fica disponível para o teste do barbeiro.
 *
 * @return array{eduardo: Profissional, neto: Profissional, usuarioDoNeto: User}
 */
function movimentoDoDia(): array
{
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);

    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Mensal, 'atendimentos' => 30]);

    $usuarioDoNeto = User::factory()->create();
    $neto = Profissional::factory()->for($usuarioDoNeto)->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);

    $rikelme = Cliente::factory()->create(['nome' => 'Rikelme']);
    Atendimento::factory()->for($eduardo, 'profissional')->for($rikelme)->create(['data' => '2026-09-16', 'hora' => '10:00', 'valor' => '45.00']);
    Atendimento::factory()->for($neto, 'profissional')->create(['cliente_id' => null, 'data' => '2026-09-16', 'hora' => '15:00', 'valor' => '35.00', 'caixinha' => '5.00']);
    Venda::factory()->for($eduardo, 'vendedor')->create(['data' => '2026-09-16', 'valor_total' => '45.00']);

    return ['eduardo' => $eduardo, 'neto' => $neto, 'usuarioDoNeto' => $usuarioDoNeto];
}

// PD-10
it('abre o painel do dia pedido em /dashboard com as props tipadas', function () {
    movimentoDoDia();

    expect(route('dashboard', absolute: false))->toBe('/dashboard');

    $this->actingAs(quemAbreOPainel(Papel::Dono))
        ->get(route('dashboard', ['data' => '2026-09-16']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('painel/index')
            ->where('data', '2026-09-16')
            ->where('resumo.data', '2026-09-16')
            ->has('resumo.barbearia')
            ->has('resumo.barbeiros', 2)
            ->has('resumo.atendimentos', 2));
});

// PD-10
it('cai em hoje no fuso de São Paulo quando a data falta ou é inválida', function (?string $data) {
    // 01:30 UTC de 17/09 ainda é 22:30 de 16/09 em São Paulo.
    $this->travelTo(CarbonImmutable::parse('2026-09-17 01:30:00', 'UTC'));
    movimentoDoDia();

    $this->actingAs(quemAbreOPainel(Papel::Dono))
        ->get(route('dashboard', $data === null ? [] : ['data' => $data]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('painel/index')
            ->where('data', '2026-09-16')
            ->where('resumo.data', '2026-09-16')
            ->has('resumo.atendimentos', 2));
})->with([
    'sem data' => null,
    'formato brasileiro' => '16/09/2026',
    'mês inexistente' => '2026-13-40',
    'texto' => 'ontem',
]);

// PD-11
it('entrega ao dono a barbearia completa, todos os barbeiros e a lista com valores', function () {
    ['eduardo' => $eduardo, 'neto' => $neto] = movimentoDoDia();

    $this->actingAs(quemAbreOPainel(Papel::Dono))
        ->get(route('dashboard', ['data' => '2026-09-16']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('painel/index')
            ->has('resumo.barbearia', fn (Assert $barbearia) => $barbearia
                ->where('atendimentos', 2)
                ->where('faturamentoCentavos', 8000)
                ->where('vendasQuantidade', 1)
                ->where('vendasCentavos', 4500)
                ->where('bebidasQuantidade', 0)
                ->where('bebidasCentavos', 0)
                ->where('caixinhaCentavos', 500)
                ->has('progresso', fn (Assert $progresso) => $progresso
                    ->where('periodo', 'mensal')
                    ->where('meta', 300)
                    ->where('realizados', 2)
                    ->etc()))
            ->has('resumo.barbeiros', 2)
            ->has('resumo.barbeiros.0', fn (Assert $cartao) => $cartao
                ->where('id', $eduardo->id)
                ->where('nome', 'Eduardo')
                ->where('atendimentosHoje', 1)
                ->where('faturamentoHojeCentavos', 4500)
                ->where('produtosVendidosHoje', 1)
                ->has('progresso')
                ->where('fotoUrl', null))
            ->where('resumo.barbeiros.1.id', $neto->id)
            ->where('resumo.barbeiros.1.progresso', null)
            ->has('resumo.atendimentos', 2)
            ->has('resumo.atendimentos.0', fn (Assert $atendimento) => $atendimento
                ->where('hora', '10:00')
                ->where('cliente', 'Rikelme')
                ->where('barbeiro', 'Eduardo')
                ->where('valorCentavos', 4500)
                ->where('formaPagamento', 'pix')));
});

// PD-12
it('omite da atendente os campos em centavos, sem zerá-los', function () {
    movimentoDoDia();

    $this->actingAs(quemAbreOPainel(Papel::Atendente))
        ->get(route('dashboard', ['data' => '2026-09-16']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('painel/index')
            ->has('resumo.barbearia', fn (Assert $barbearia) => $barbearia
                ->where('atendimentos', 2)
                ->where('vendasQuantidade', 1)
                ->where('bebidasQuantidade', 0)
                ->has('progresso')
                ->missing('faturamentoCentavos')
                ->missing('vendasCentavos')
                ->missing('bebidasCentavos')
                ->missing('caixinhaCentavos'))
            ->has('resumo.barbeiros', 2)
            ->has('resumo.barbeiros.0', fn (Assert $cartao) => $cartao
                ->has('id')
                ->where('nome', 'Eduardo')
                ->where('atendimentosHoje', 1)
                ->where('produtosVendidosHoje', 1)
                ->has('progresso')
                ->where('fotoUrl', null)
                ->missing('faturamentoHojeCentavos'))
            ->missing('resumo.barbeiros.1.faturamentoHojeCentavos')
            ->has('resumo.atendimentos', 2)
            ->has('resumo.atendimentos.0', fn (Assert $atendimento) => $atendimento
                ->where('hora', '10:00')
                ->where('cliente', 'Rikelme')
                ->where('barbeiro', 'Eduardo')
                ->where('formaPagamento', 'pix')
                ->missing('valorCentavos'))
            ->missing('resumo.atendimentos.1.valorCentavos'));
});

// PD-13
it('entrega ao barbeiro só o próprio cartão e a própria lista, e a barbearia em contagem', function () {
    ['neto' => $neto, 'usuarioDoNeto' => $usuarioDoNeto] = movimentoDoDia();

    $this->actingAs($usuarioDoNeto)
        ->get(route('dashboard', ['data' => '2026-09-16']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('painel/index')
            ->has('resumo.barbearia', fn (Assert $barbearia) => $barbearia
                ->where('atendimentos', 2)
                ->has('progresso')
                ->missing('faturamentoCentavos')
                ->missing('vendasCentavos')
                ->missing('bebidasCentavos')
                ->missing('caixinhaCentavos')
                ->etc())
            ->has('resumo.barbeiros', 1)
            ->has('resumo.barbeiros.0', fn (Assert $cartao) => $cartao
                ->where('id', $neto->id)
                ->where('nome', 'Neto')
                ->where('atendimentosHoje', 1)
                ->where('faturamentoHojeCentavos', 3500)
                ->where('produtosVendidosHoje', 0)
                ->where('progresso', null)
                ->where('fotoUrl', null))
            ->has('resumo.atendimentos', 1)
            ->has('resumo.atendimentos.0', fn (Assert $atendimento) => $atendimento
                ->where('hora', '15:00')
                ->where('cliente', 'Sem cadastro')
                ->where('barbeiro', 'Neto')
                ->where('valorCentavos', 3500)
                ->where('formaPagamento', 'pix')));
});

// PD-15
it('usa um controller invocável, sem outro método público, que autoriza, chama a Query e renderiza', function () {
    $rota = Route::getRoutes()->getByName('dashboard');

    expect($rota)->not->toBeNull()
        ->and($rota->uri())->toBe('dashboard')
        ->and($rota->getControllerClass())->toBe(PainelController::class)
        ->and($rota->getActionMethod())->toBeIn(['__invoke', PainelController::class]); // controller invocável

    $classe = new ReflectionClass(PainelController::class);
    $publicos = array_map(
        fn (ReflectionMethod $metodo): string => $metodo->getName(),
        array_filter(
            $classe->getMethods(ReflectionMethod::IS_PUBLIC),
            fn (ReflectionMethod $metodo): bool => $metodo->getDeclaringClass()->getName() === PainelController::class,
        ),
    );
    $codigo = (string) file_get_contents((string) $classe->getFileName());

    expect(array_values($publicos))->toBe(['__invoke'])
        ->and($codigo)->toContain('authorize')
        ->and($codigo)->toContain('ResumoDoDiaQuery')
        ->and($codigo)->toContain('Inertia::render');
});
