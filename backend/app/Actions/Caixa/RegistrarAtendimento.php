<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Data\Caixa\RegistrarAtendimentoData;
use App\Models\Atendimento;
use App\Models\Servico;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Lança um atendimento no caixa de hoje com os serviços feitos. O preço de cada serviço fica
 * congelado no lançamento: a tabela vale como sugestão e, se o valor cobrado for diferente da soma
 * (desconto), a diferença é distribuída na proporção dos preços, com os centavos no último item.
 *
 * Idempotente pela chave gerada na tela: a mesma chave devolve o atendimento já lançado.
 */
final class RegistrarAtendimento
{
    public function handle(RegistrarAtendimentoData $dados): Atendimento
    {
        $existente = Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

        if ($existente !== null) {
            return $existente;
        }

        try {
            return DB::transaction(fn (): Atendimento => $this->lancar($dados));
        } catch (UniqueConstraintViolationException $e) {
            return Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first() ?? throw $e;
        }
    }

    private function lancar(RegistrarAtendimentoData $dados): Atendimento
    {
        $atendimento = Atendimento::query()->create([
            'chave_idempotencia' => $dados->chaveIdempotencia,
            'profissional_id' => $dados->profissionalId,
            'cliente_id' => $dados->clienteId,
            'data' => Hoje::data()->toDateString(),
            'hora' => CarbonImmutable::now(Hoje::FUSO)->format('H:i:s'),
            'valor' => $dados->valor,
            'forma_pagamento' => $dados->formaPagamento,
            'caixinha' => $dados->caixinha,
            'observacao' => $dados->observacao,
            'estilo_de_corte_id' => $dados->estiloDeCorteId,
        ]);

        $atendimento->servicos()->attach($this->precosCongelados($dados->servicoIds, Dinheiro::centavos($dados->valor)));

        return $atendimento;
    }

    /**
     * Preço de cada serviço no pivot, somando exatamente o valor cobrado.
     *
     * @param  list<string>  $servicoIds
     * @return array<string, array{preco: string}>
     */
    private function precosCongelados(array $servicoIds, int $cobrado): array
    {
        $tabela = Servico::query()->whereKey($servicoIds)->get(['id', 'preco'])
            ->mapWithKeys(fn (Servico $servico): array => [$servico->id => Dinheiro::centavos($servico->preco)]);
        $total = array_sum(array_map(fn (string $id): int => $tabela->get($id, 0), $servicoIds));
        $precos = [];
        $distribuido = 0;

        foreach ($servicoIds as $indice => $id) {
            $preco = $indice === array_key_last($servicoIds)
                ? $cobrado - $distribuido
                : ($total === 0 ? 0 : intdiv($tabela->get($id, 0) * $cobrado, $total));
            $distribuido += $preco;
            $precos[$id] = ['preco' => number_format($preco / 100, 2, '.', '')];
        }

        return $precos;
    }
}
