<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

/**
 * Onde ficam as fotos de perfil da equipe e como virar o caminho gravado numa URL para a tela.
 *
 * O disco vem de config('filesystems.fotos'): "public" localmente, o bucket no Laravel Cloud.
 */
final class FotosDaEquipe
{
    /** Pasta das fotos dentro do disco. */
    public const string PASTA = 'profissionais';

    public static function disco(): Filesystem
    {
        return Storage::disk(Config::string('filesystems.fotos'));
    }

    /**
     * URL pública da foto, ou null quando o profissional não tem foto.
     */
    public static function url(?string $caminho): ?string
    {
        return $caminho === null ? null : self::disco()->url($caminho);
    }
}
