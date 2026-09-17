<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

/**
 * Onde ficam as fotos que as telas mostram (perfil da equipe e cardápio de cortes) e como virar o
 * caminho gravado numa URL.
 *
 * O disco vem de config('filesystems.fotos'): "public" localmente, o bucket no Laravel Cloud.
 */
final class Fotos
{
    /** Pasta das fotos de perfil da equipe dentro do disco. */
    public const string EQUIPE = 'profissionais';

    /** Pasta das fotos dos estilos do cardápio de cortes. */
    public const string CARDAPIO = 'cardapio';

    public static function disco(): Filesystem
    {
        return Storage::disk(Config::string('filesystems.fotos'));
    }

    /**
     * URL pública da foto, ou null quando não há foto.
     */
    public static function url(?string $caminho): ?string
    {
        return $caminho === null ? null : self::disco()->url($caminho);
    }
}
