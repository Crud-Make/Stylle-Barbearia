<?php

declare(strict_types=1);

namespace App\Support;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Cache com proteção contra stampede: só um processo reidrata a chave, os outros esperam e
 * leem o resultado. Toda Query que cacheia usa isto, nunca Cache::remember direto.
 */
final class CacheComLock
{
    /**
     * Segundos que o lock vive se quem o pegou morrer sem soltar.
     */
    private const int VIDA_DO_LOCK = 10;

    /**
     * Segundos que um processo espera pelo lock antes de gerar por conta própria.
     */
    private const int ESPERA_PELO_LOCK = 5;

    /**
     * Devolve o valor da chave; se não estiver em cache, gera sob lock e grava por $segundos.
     *
     * Valor null conta como ausente: o gerador roda de novo na próxima chamada.
     * Se o lock não vier em ESPERA_PELO_LOCK segundos, gera assim mesmo (dado fresco vale mais do
     * que erro na tela) e registra no log, porque é sinal de gerador lento ou lock preso.
     */
    public static function lembrar(string $chave, int $segundos, Closure $gerar): mixed
    {
        $valor = Cache::get($chave);

        if ($valor !== null) {
            return $valor;
        }

        $lock = Cache::lock("lock:{$chave}", self::VIDA_DO_LOCK);

        try {
            $lock->block(self::ESPERA_PELO_LOCK);
        } catch (LockTimeoutException) {
            Log::warning("Cache: lock de [{$chave}] não veio em ".self::ESPERA_PELO_LOCK.' s; gerando sem lock.');

            return self::gerarEGravar($chave, $segundos, $gerar);
        }

        try {
            // Double-check: quem segurava o lock pode ter acabado de gravar a chave.
            return Cache::get($chave) ?? self::gerarEGravar($chave, $segundos, $gerar);
        } finally {
            $lock->release();
        }
    }

    private static function gerarEGravar(string $chave, int $segundos, Closure $gerar): mixed
    {
        $valor = $gerar();

        Cache::put($chave, $valor, $segundos);

        return $valor;
    }
}
