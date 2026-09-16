<?php

declare(strict_types=1);

use App\Data\Caixa\OpcaoDeBarbeiroData;
use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Caixa\OpcaoDeServicoData;
use App\Enums\CategoriaServico;
use App\Enums\Papel;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Caixa\OpcoesDeAtendimentoQuery;

covers(OpcoesDeAtendimentoQuery::class);

it('oferece quem atende, os serviços ativos com preço e os clientes por nome', function () {
    Profissional::factory()->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);
    Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    Profissional::factory()->create(['nome' => 'Luan', 'papel' => Papel::Dono, 'faz_atendimento' => true]);
    Profissional::factory()->create(['nome' => 'Ariele', 'papel' => Papel::Atendente, 'faz_atendimento' => false]);
    Profissional::factory()->create(['nome' => 'Antigo', 'papel' => Papel::Barbeiro, 'ativo' => false]);
    Servico::factory()->create(['nome' => 'Luzes', 'categoria' => CategoriaServico::Extra, 'preco' => '120.00']);
    Servico::factory()->create(['nome' => 'Corte militar', 'preco' => '30.00']);
    Servico::factory()->create(['nome' => 'Barba', 'preco' => '30.50']);
    Servico::factory()->create(['nome' => 'Desativado', 'ativo' => false]);
    Cliente::factory()->create(['nome' => 'Zé', 'telefone' => null]);
    Cliente::factory()->create(['nome' => 'Ana', 'telefone' => '+5561999998888']);

    $opcoes = app(OpcoesDeAtendimentoQuery::class)->handle();

    expect(array_map(fn (OpcaoDeBarbeiroData $barbeiro): string => $barbeiro->nome, $opcoes->barbeiros))->toBe(['Eduardo', 'Luan', 'Neto'])
        ->and(array_map(fn (OpcaoDeServicoData $servico): array => [$servico->nome, $servico->categoria, $servico->precoCentavos], $opcoes->servicos))
        ->toBe([['Barba', 'comum', 3050], ['Corte militar', 'comum', 3000], ['Luzes', 'extra', 12000]])
        ->and(array_map(fn (OpcaoDeClienteData $cliente): array => [$cliente->nome, $cliente->telefone], $opcoes->clientes))
        ->toBe([['Ana', '+5561999998888'], ['Zé', null]]);
});
