<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Edição recusada: o débito já foi pago. A mensagem vai para a tela dos inadimplentes como erro do
 * campo "fiado" (bootstrap/app.php).
 */
final class FiadoNaoAlterado extends RuntimeException {}
