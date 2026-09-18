<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\TipoProduto;
use App\Http\Controllers\Loja\EstoqueDaLojaController;
use App\Http\Controllers\Loja\LojaController;
use App\Http\Requests\Loja\MovimentarEstoqueRequest;
use App\Models\Produto;
use App\Queries\Loja\MovimentosDaLojaQuery;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(EstoqueDaLojaController::class, MovimentarEstoqueRequest::class, MovimentosDaLojaQuery::class, LojaController::class);

it('o dono dá entrada e saída e a loja mostra o estoque e as últimas movimentações', function () {
    $dono = usuarioDaEquipe();
    $dono->update(['name' => 'Luan']);
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Pomada grande', 'estoque' => null, 'estoque_minimo' => 3]);

    $this->actingAs($dono)
        ->post(route('loja.estoque.store', $pomada), ['chave_idempotencia' => (string) Str::uuid(), 'tipo' => 'entrada', 'quantidade' => '12'])
        ->assertRedirect(route('loja.index'))
        ->assertInertiaFlash('toast.message', 'Entrada de 12 Pomada grande registrada.');
    $this->actingAs($dono)
        ->post(route('loja.estoque.store', $pomada), ['chave_idempotencia' => (string) Str::uuid(), 'tipo' => 'saida', 'quantidade' => '1', 'motivo' => 'Usada no salão'])
        ->assertInertiaFlash('toast.message', 'Saída de 1 Pomada grande registrada.');

    $this->actingAs($dono)->get(route('loja.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('produtos.0.estoque', 11)
            ->where('produtos.0.estoqueMinimo', 3)
            ->has('movimentos', 2)
            ->where('movimentos.0.tipo', 'saida')
            ->where('movimentos.0.motivo', 'Usada no salão')
            ->where('movimentos.0.produto', 'Pomada grande')
            ->where('movimentos.0.registradoPor', 'Luan'));
});

it('valida a movimentação e pede motivo na saída', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'estoque' => 5]);

    $this->actingAs(usuarioDaEquipe())
        ->post(route('loja.estoque.store', $pomada), ['chave_idempotencia' => (string) Str::uuid(), 'tipo' => 'saida', 'quantidade' => '0'])
        ->assertSessionHasErrors(['quantidade' => 'A quantidade precisa ser pelo menos 1.', 'motivo' => 'Diga o motivo da saída (perda, uso no salão, devolução).']);

    expect($pomada->refresh()->estoque)->toBe(5);
});

it('só o dono movimenta, e só produto da loja', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'estoque' => 5]);
    $cerveja = Produto::factory()->expositor()->create();
    $entrada = fn () => ['chave_idempotencia' => (string) Str::uuid(), 'tipo' => 'entrada', 'quantidade' => '1'];

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('loja.estoque.store', $pomada), $entrada())->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->post(route('loja.estoque.store', $cerveja), $entrada())->assertForbidden();

    expect($pomada->refresh()->estoque)->toBe(5);
});
