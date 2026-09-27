<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * "Recebi" recusado: o fiado já foi pago ou o caixa de hoje não está aberto. A mensagem vai para a
 * tela do fiado como erro do campo "fiado" (bootstrap/app.php).
 */
final class FiadoNaoRecebido extends RuntimeException {}
