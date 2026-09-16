<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\ConfigurationUrlParser;

/**
 * Para onde aponta uma conexão de banco, com a URL (DB_URL) já decomposta.
 *
 * Os Postgres locais do compose.yaml são pgsql em loopback: teste na porta 54329 e dev na 54330.
 * Qualquer outro destino, inclusive outro Postgres da máquina na 5432, conta como remoto.
 * Quem usa: a trava de comandos do Artisan (AppServiceProvider), que aceita os dois locais, e o
 * RefreshDatabase dos testes (Tests\TestCase), que só aceita o de teste.
 */
final readonly class DestinoDoBanco
{
    private function __construct(
        public string $driver,
        public string $host,
        public int $porta,
        public string $banco,
    ) {}

    /**
     * @param  array<string, mixed>  $conexao  Uma entrada de config('database.connections').
     */
    public static function daConexao(array $conexao): self
    {
        /** @var array<string, mixed> $resolvida */
        $resolvida = (new ConfigurationUrlParser)->parseConfiguration($conexao);

        return new self(
            driver: self::texto($resolvida['driver'] ?? null),
            host: self::texto($resolvida['host'] ?? null),
            porta: (int) self::texto($resolvida['port'] ?? null),
            banco: self::texto($resolvida['database'] ?? null),
        );
    }

    public function ehOPostgresDeTeste(): bool
    {
        return $this->ehPgsqlEmLoopback() && $this->porta === 54329;
    }

    public function ehUmPostgresLocal(): bool
    {
        return $this->ehPgsqlEmLoopback() && in_array($this->porta, [54329, 54330], true);
    }

    private function ehPgsqlEmLoopback(): bool
    {
        return $this->driver === 'pgsql'
            && in_array($this->host, ['127.0.0.1', 'localhost', '::1', '[::1]'], true);
    }

    /**
     * Destino legível para mensagem de erro, sem usuário nem senha.
     */
    public function descricao(): string
    {
        return "{$this->driver}://{$this->host}:{$this->porta}/{$this->banco}";
    }

    private static function texto(mixed $valor): string
    {
        return is_scalar($valor) ? (string) $valor : '';
    }
}
