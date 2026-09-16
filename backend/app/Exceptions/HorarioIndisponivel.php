<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * O horário pedido não cabe na agenda do barbeiro. A mensagem vai para a tela como erro do campo
 * "hora" (ver bootstrap/app.php).
 */
final class HorarioIndisponivel extends RuntimeException {}
