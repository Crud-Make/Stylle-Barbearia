<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * O gateway de pagamento não respondeu ou recusou o pedido. O Job tenta de novo; esgotadas as
 * tentativas, o Pix é dado como falho e o horário é liberado (RegistrarFalhaNoPix).
 */
final class GatewayIndisponivel extends RuntimeException {}
