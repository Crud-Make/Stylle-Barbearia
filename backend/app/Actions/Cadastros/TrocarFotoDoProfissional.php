<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Actions\Fotos\GuardarFoto;
use App\Data\FotoEnviadaData;
use App\Models\Profissional;
use App\Support\Fotos;
use Throwable;

/**
 * Troca só a foto de perfil de um integrante da equipe (tela do barbeiro, no app instalado). A foto
 * nova é gravada antes de salvar e apagada se o salvar falhar; a antiga só sai do disco depois.
 */
final class TrocarFotoDoProfissional
{
    public function __construct(private readonly GuardarFoto $guardarFoto) {}

    public function handle(Profissional $profissional, FotoEnviadaData $foto): void
    {
        $fotoAntiga = $profissional->foto_path;
        $fotoNova = $this->guardarFoto->handle($foto, Fotos::EQUIPE);

        try {
            $profissional->update(['foto_path' => $fotoNova]);
        } catch (Throwable $erro) {
            Fotos::disco()->delete($fotoNova);

            throw $erro;
        }

        if ($fotoAntiga !== null) {
            Fotos::disco()->delete($fotoAntiga);
        }
    }
}
