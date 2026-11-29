<?php

declare(strict_types=1);

namespace App\Data;

use Illuminate\Support\Facades\Config;
use Spatie\LaravelData\Data;

/**
 * A marca da barbearia desta instalação (config/marca.php, escolhida por MARCA no .env).
 *
 * Os arquivos ficam em public/marcas/<slug>/: a tela monta /marcas/<slug>/logo.png e icone.png.
 */
final class MarcaData extends Data
{
    public function __construct(
        /** Pasta dos arquivos em public/marcas/. */
        public string $slug,
        /** Nome curto: "<nome> Shop", "Clube <nome>", "<nome> Barbeiro". */
        public string $nome,
        public string $nomeCompleto,
        /** A arte é escura sobre transparente: o tema escuro e as faixas pretas a invertem. */
        public bool $logoEscura,
        /** Cor de destaque da marca (hex). */
        public string $destaque,
        /** WhatsApp da barbearia só com dígitos ("5561999998888"), para o wa.me; null sem número. */
        public ?string $whatsapp = null,
    ) {}

    public static function daConfig(): self
    {
        return new self(
            slug: Config::string('marca.slug'),
            nome: Config::string('marca.nome'),
            nomeCompleto: Config::string('marca.nome_completo'),
            logoEscura: Config::boolean('marca.logo_escura'),
            destaque: Config::string('marca.destaque'),
            whatsapp: self::soDigitos(config('marca.whatsapp')),
        );
    }

    private static function soDigitos(mixed $numero): ?string
    {
        $digitos = is_string($numero) ? preg_replace('/\D/', '', $numero) : null;

        return $digitos === null || $digitos === '' ? null : $digitos;
    }
}
