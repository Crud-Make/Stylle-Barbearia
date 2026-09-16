<?php

declare(strict_types=1);

namespace Tests;

use App\Support\DestinoDoBanco;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    /**
     * Última trava antes do migrate:fresh do RefreshDatabase: só o Postgres local de teste.
     *
     * O phpunit.xml força DB_URL e APP_CONFIG_CACHE, mas um phpunit.xml alterado ou um runner que
     * não o leia levariam o migrate:fresh para o banco do .env. Fica em setUpTraits (e não em
     * beforeRefreshingDatabase, que o trait RefreshDatabase da classe gerada pelo Pest sobrescreve).
     *
     * @return array<class-string, class-string>
     */
    protected function setUpTraits()
    {
        $this->ensureTestDatabase();

        return parent::setUpTraits();
    }

    protected function ensureTestDatabase(): void
    {
        $conexao = config()->string('database.default');
        $destino = DestinoDoBanco::daConexao(config()->array("database.connections.{$conexao}"));

        if (! $destino->ehOPostgresDeTeste()) {
            throw new RuntimeException("Testes recusados: a conexão [{$conexao}] aponta para {$destino->descricao()}, não para o Postgres local de teste (127.0.0.1:54329).");
        }
    }
}
