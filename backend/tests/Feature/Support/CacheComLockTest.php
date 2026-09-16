<?php

declare(strict_types=1);

use App\Support\CacheComLock;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

covers(CacheComLock::class);

it('returns the cached value without running the generator', function () {
    Cache::put('painel', 'do cache', 60);

    $valor = CacheComLock::lembrar('painel', 60, fn () => throw new LogicException('não deveria gerar'));

    expect($valor)->toBe('do cache');
});

it('generates, stores and releases the lock on a cache miss', function () {
    $geracoes = 0;

    $valor = CacheComLock::lembrar('painel', 60, function () use (&$geracoes) {
        $geracoes++;

        return ['total' => 3];
    });
    $segundaLeitura = CacheComLock::lembrar('painel', 60, fn () => throw new LogicException('já está no cache'));

    expect($valor)->toBe(['total' => 3])
        ->and($segundaLeitura)->toBe(['total' => 3])
        ->and($geracoes)->toBe(1)
        ->and(Cache::get('painel'))->toBe(['total' => 3])
        ->and(Cache::lock('lock:painel', 10)->get())->toBeTrue('o lock tem de ser solto depois de gerar');
});

it('stores the value with the given ttl', function () {
    $this->travelTo(now());

    CacheComLock::lembrar('painel', 60, fn () => 'gerado');

    $this->travel(61)->seconds();

    expect(Cache::get('painel'))->toBeNull();
});

it('treats a cached null as a miss and generates again', function () {
    Cache::put('painel', null, 60);

    expect(CacheComLock::lembrar('painel', 60, fn () => 'gerado'))->toBe('gerado');
});

it('releases the lock even when the generator throws', function () {
    expect(fn () => CacheComLock::lembrar('painel', 60, fn () => throw new RuntimeException('banco caiu')))
        ->toThrow(RuntimeException::class, 'banco caiu')
        ->and(Cache::get('painel'))->toBeNull()
        ->and(Cache::lock('lock:painel', 10)->get())->toBeTrue();
});

it('reads the value another process stored while it waited for the lock', function () {
    $lock = Mockery::mock(Lock::class);
    $lock->shouldReceive('block')->with(5)->once()->andReturnTrue();
    $lock->shouldReceive('release')->once()->andReturnTrue();

    Cache::shouldReceive('get')->with('painel')->twice()->andReturn(null, 'de outro processo');
    Cache::shouldReceive('lock')->with('lock:painel', 10)->once()->andReturn($lock);
    Cache::shouldReceive('put')->never();

    $valor = CacheComLock::lembrar('painel', 60, fn () => throw new LogicException('outro processo já gerou'));

    expect($valor)->toBe('de outro processo');
});

it('generates without the lock and logs when the lock times out', function () {
    $lock = Mockery::mock(Lock::class);
    $lock->shouldReceive('block')->with(5)->once()->andThrow(new LockTimeoutException);
    $lock->shouldReceive('release')->never();

    Cache::shouldReceive('get')->with('painel')->once()->andReturnNull();
    Cache::shouldReceive('lock')->with('lock:painel', 10)->once()->andReturn($lock);
    Cache::shouldReceive('put')->with('painel', 'gerado sem lock', 60)->once();
    Log::shouldReceive('warning')->withArgs(fn (string $mensagem): bool => str_contains($mensagem, '[painel]'))->once();

    $valor = CacheComLock::lembrar('painel', 60, fn () => 'gerado sem lock');

    expect($valor)->toBe('gerado sem lock');
});
