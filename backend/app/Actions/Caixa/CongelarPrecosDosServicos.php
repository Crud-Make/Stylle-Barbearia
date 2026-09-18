<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Models\Servico;
use App\Support\Dinheiro;

/**
 * Preço de cada serviço de um atendimento, para o pivot, somando exatamente o valor cobrado. A
 * tabela vale como sugestão: se o cobrado for diferente da soma (desconto ou acréscimo), a diferença
 * é distribuída na proporção dos preços, com os centavos no último item.
 */
final class CongelarPrecosDosServicos
{
    /**
     * @param  list<string>  $servicoIds
     * @return array<string, array{preco: string}>
     */
    public function handle(array $servicoIds, int $cobradoCentavos): array
    {
        $tabela = Servico::query()->whereKey($servicoIds)->get(['id', 'preco'])
            ->mapWithKeys(fn (Servico $servico): array => [$servico->id => Dinheiro::centavos($servico->preco)]);
        $total = array_sum(array_map(fn (string $id): int => $tabela->get($id, 0), $servicoIds));
        $precos = [];
        $distribuido = 0;

        foreach ($servicoIds as $indice => $id) {
            $preco = $indice === array_key_last($servicoIds)
                ? $cobradoCentavos - $distribuido
                : ($total === 0 ? 0 : intdiv($tabela->get($id, 0) * $cobradoCentavos, $total));
            $distribuido += $preco;
            $precos[$id] = ['preco' => number_format($preco / 100, 2, '.', '')];
        }

        return $precos;
    }
}
