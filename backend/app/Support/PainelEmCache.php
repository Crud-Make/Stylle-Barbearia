<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Chave do resumo do painel em cache. A versão entra na chave: mexeu numa meta, a versão sobe e o
 * painel volta a ser montado na hora, sem esperar os 30 s do cache vencerem. Versão perdida (cache
 * limpo) só faz o painel ser montado de novo, que é o pior caso aceitável.
 */
final class PainelEmCache
{
    private const string VERSAO = 'painel:versao';

    public static function chave(string $dia, ?string $profissionalId): string
    {
        return 'painel:'.self::versao().":{$dia}:".($profissionalId ?? 'todos');
    }

    /** Alguma coisa que o painel mostra mudou: a próxima leitura monta tudo de novo. */
    public static function mudou(): void
    {
        Cache::forever(self::VERSAO, self::versao() + 1);
    }

    private static function versao(): int
    {
        $versao = Cache::get(self::VERSAO);

        return is_int($versao) ? $versao : 1;
    }
}
