<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Foto de perfil recebida no formulário da equipe, já validada pelo SalvarProfissionalRequest.
 *
 * Só o caminho do arquivo temporário e a extensão tirada do conteúdo (não do nome enviado): a
 * Action grava sem conhecer o upload HTTP.
 */
final readonly class FotoEnviadaData
{
    public function __construct(
        public string $caminhoTemporario,
        public string $extensao,
    ) {}
}
