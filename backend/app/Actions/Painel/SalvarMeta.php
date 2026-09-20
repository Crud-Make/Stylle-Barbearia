<?php

declare(strict_types=1);

namespace App\Actions\Painel;

use App\Data\Painel\SalvarMetaData;
use App\Models\Meta;
use App\Support\PainelEmCache;
use Illuminate\Support\Facades\DB;

/**
 * Grava a meta de cortes de um barbeiro ou, sem profissional, a da barbearia inteira. Cada um tem
 * uma meta só: trocar o período apaga a do período antigo. O painel em cache é invalidado para o
 * número novo aparecer na hora. Salvar a mesma meta duas vezes dá o mesmo resultado.
 */
final class SalvarMeta
{
    public function handle(SalvarMetaData $dados): Meta
    {
        $meta = DB::transaction(function () use ($dados): Meta {
            Meta::query()
                ->where('profissional_id', $dados->profissionalId)
                ->where('periodo', '!=', $dados->periodo->value)
                ->delete();

            return Meta::query()->updateOrCreate(
                ['profissional_id' => $dados->profissionalId, 'periodo' => $dados->periodo],
                ['atendimentos' => $dados->atendimentos],
            );
        });

        PainelEmCache::mudou();

        return $meta;
    }
}
