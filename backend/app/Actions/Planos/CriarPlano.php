<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Data\Planos\CriarPlanoData;
use App\Enums\TipoPlano;
use App\Models\Plano;
use App\Models\Servico;
use Illuminate\Support\Facades\DB;

/**
 * Cria um plano à venda pela aba Planos (só o dono, docs/negocio.md, 29/11). Vale como os três da
 * barbearia: mensal, cada vinda gasta 1 atendimento de cabelo, barba ou os dois.
 */
final class CriarPlano
{
    public function handle(CriarPlanoData $dados): Plano
    {
        return DB::transaction(function () use ($dados): Plano {
            $plano = Plano::query()->create([
                'nome' => $dados->nome,
                'preco' => $dados->valores->preco,
                'quantidade_usos' => $dados->valores->atendimentos,
                'validade_dias' => $dados->valores->validadeDias,
                'ativo' => true,
                'tipo' => TipoPlano::Mensal,
            ]);

            $servicos = Servico::query()->whereRaw('lower(nome) in (?, ?)', ['cabelo', 'barba'])->get(['id']);
            $plano->servicos()->attach($servicos->mapWithKeys(fn (Servico $servico): array => [$servico->id => ['quantidade' => null]])->all());

            return $plano;
        });
    }
}
