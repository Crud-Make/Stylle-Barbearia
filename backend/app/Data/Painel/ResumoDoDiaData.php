<?php

declare(strict_types=1);

namespace App\Data\Painel;

use App\Enums\Papel;
use Spatie\LaravelData\Data;

/**
 * Tudo que o painel do dia mostra. Os campos em centavos existem sempre aqui; quem os vê é
 * decidido em paraPapel(), na hora de mandar para a tela.
 */
final class ResumoDoDiaData extends Data
{
    /**
     * @param  array<int, CartaoDoBarbeiroData>  $barbeiros
     * @param  array<int, AtendimentoDoDiaData>  $atendimentos
     */
    public function __construct(
        public string $data,
        public IndicadoresDaBarbeariaData $barbearia,
        public array $barbeiros,
        public array $atendimentos,
    ) {}

    /**
     * Props para o front conforme o papel: dono vê tudo; atendente não vê nenhum valor em R$;
     * barbeiro vê os próprios valores, mas não os da barbearia.
     *
     * @return array<string, mixed>
     */
    public function paraPapel(Papel $papel): array
    {
        if ($papel === Papel::Dono) {
            return $this->toArray();
        }

        $barbearia = $this->barbearia->toArray();
        unset($barbearia['faturamentoCentavos'], $barbearia['vendasCentavos'], $barbearia['bebidasCentavos'], $barbearia['caixinhaCentavos']);

        $semValores = $papel === Papel::Atendente;

        return [
            'data' => $this->data,
            'barbearia' => $barbearia,
            'barbeiros' => array_map(
                fn (CartaoDoBarbeiroData $cartao): array => $semValores ? array_diff_key($cartao->toArray(), ['faturamentoHojeCentavos' => 0]) : $cartao->toArray(),
                $this->barbeiros,
            ),
            'atendimentos' => array_map(
                fn (AtendimentoDoDiaData $linha): array => $semValores ? array_diff_key($linha->toArray(), ['valorCentavos' => 0]) : $linha->toArray(),
                $this->atendimentos,
            ),
        ];
    }
}
