<?php

declare(strict_types=1);

use App\Support\CacheComLock;
use Dotenv\Dotenv;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Redis de verdade
|--------------------------------------------------------------------------
|
| O resto da suíte usa cache array e fila sync (phpunit.xml). Este arquivo é o único que fala com
| o Redis do compose.yaml (stally-redis, REDIS_HOST/REDIS_PORT do phpunit.xml; no CI, o service
| redis na 6379), para o gate quebrar quando o Redis, a extensão phpredis ou a config de cache,
| lock e fila deixarem de funcionar. Chaves com sufixo único: a suíte roda em paralelo.
|
*/

beforeEach(function () {
    $host = config()->string('database.redis.default.host');
    $porta = config()->string('database.redis.default.port');

    try {
        Redis::connection()->client()->ping();
    } catch (Throwable $erro) {
        $this->fail("Redis não responde em {$host}:{$porta} ({$erro->getMessage()}). Suba com composer redis:up (ou composer infra:up).");
    }

    $this->chave = 'teste:'.Str::uuid();
});

afterEach(function () {
    Cache::store('redis')->forget($this->chave);
    Cache::store('redis')->lock("lock:{$this->chave}")->forceRelease();
});

it('uses phpredis as the client', function () {
    expect(config()->string('database.redis.client'))->toBe('phpredis')
        ->and(Redis::connection()->client())->toBeInstanceOf(\Redis::class);
});

it('stores and expires values in the redis cache store', function () {
    Cache::store('redis')->put($this->chave, ['total' => 3], 60);

    expect(Cache::store('redis')->get($this->chave))->toBe(['total' => 3])
        ->and(Cache::store('redis')->getStore()->connection()->ttl(config()->string('cache.prefix').$this->chave))->toBeBetween(1, 60);
});

it('holds an exclusive lock in redis until it is released', function () {
    $lock = Cache::store('redis')->lock("lock:{$this->chave}", 10);

    expect($lock->get())->toBeTrue()
        ->and(Cache::store('redis')->lock("lock:{$this->chave}", 10)->get())->toBeFalse();

    $lock->release();

    expect(Cache::store('redis')->lock("lock:{$this->chave}", 10)->get())->toBeTrue();
});

it('runs CacheComLock on top of the redis store', function () {
    config(['cache.default' => 'redis']);

    $geracoes = 0;
    $gerar = function () use (&$geracoes) {
        $geracoes++;

        return 'gerado';
    };

    expect(CacheComLock::lembrar($this->chave, 60, $gerar))->toBe('gerado')
        ->and(CacheComLock::lembrar($this->chave, 60, $gerar))->toBe('gerado')
        ->and($geracoes)->toBe(1)
        ->and(Cache::store('redis')->lock("lock:{$this->chave}", 10)->get())->toBeTrue();
});

it('is the queue connection of the application env', function () {
    $env = Dotenv::parse((string) file_get_contents(base_path('.env.example')));

    expect($env)->toMatchArray([
        'CACHE_STORE' => 'redis',
        'QUEUE_CONNECTION' => 'redis',
        'SESSION_DRIVER' => 'database',
        'REDIS_CLIENT' => 'phpredis',
    ])
        ->and(config()->string('queue.connections.redis.driver'))->toBe('redis');
});
