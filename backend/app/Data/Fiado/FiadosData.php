<?php

declare(strict_types=1);

namespace App\Data\Fiado;

use Spatie\LaravelData\Data;

/**
 * Tela do fiado: os abertos (do mais antigo ao mais novo), o total que está na rua e quantos
 * clientes devem, e os recebidos no mês.
 */
final class FiadosData extends Data
{
    /**
     * @param  array<int, FiadoEmAbertoData>  $emAberto
     * @param  array<int, FiadoRecebidoData>  $recebidosNoMes
     */
    public function __construct(
        public array $emAberto,
        public int $totalEmAbertoCentavos,
        public int $clientesDevendo,
        public array $recebidosNoMes,
        public int $totalRecebidoNoMesCentavos,
    ) {}
}
