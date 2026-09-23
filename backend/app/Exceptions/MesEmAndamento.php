<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * O mês ainda não terminou e não pode ser fechado. A mensagem vai para a tela como erro do campo
 * "mes" (ver bootstrap/app.php).
 */
final class MesEmAndamento extends RuntimeException {}
