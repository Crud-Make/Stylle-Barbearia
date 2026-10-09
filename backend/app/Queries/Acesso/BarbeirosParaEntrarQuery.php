<?php

declare(strict_types=1);

namespace App\Queries\Acesso;

use App\Data\Acesso\BarbeiroParaEntrarData;
use App\Models\Profissional;
use App\Support\Fotos;

/**
 * Os nomes da tela "Quem é você?" do app do barbeiro (Profissional::entramSemSenha).
 */
final readonly class BarbeirosParaEntrarQuery
{
    /**
     * @return array<int, BarbeiroParaEntrarData>
     */
    public function handle(): array
    {
        return Profissional::entramSemSenha()->get(['id', 'nome', 'foto_path'])
            ->map(fn (Profissional $profissional) => new BarbeiroParaEntrarData(
                id: $profissional->id,
                nome: $profissional->nome,
                fotoUrl: Fotos::url($profissional->foto_path),
            ))
            ->all();
    }
}
