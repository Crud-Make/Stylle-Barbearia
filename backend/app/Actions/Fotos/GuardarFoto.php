<?php

declare(strict_types=1);

namespace App\Actions\Fotos;

use App\Data\FotoEnviadaData;
use App\Exceptions\FotoNaoGravada;
use App\Support\Fotos;
use Illuminate\Support\Str;

/**
 * Grava uma foto recebida em <pasta>/<uuid>.<ext> no disco de fotos e devolve o caminho. Usada pelo
 * cadastro da equipe e pelo cardápio de cortes; quem chama decide quando apagar a foto antiga.
 */
final class GuardarFoto
{
    public function handle(FotoEnviadaData $foto, string $pasta): string
    {
        $caminho = Fotos::disco()->putFileAs($pasta, $foto->caminhoTemporario, Str::uuid()->toString().'.'.$foto->extensao);

        if ($caminho === false) {
            throw new FotoNaoGravada('Não foi possível guardar a foto. Tente de novo.');
        }

        return $caminho;
    }
}
