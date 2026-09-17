<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * O disco de fotos recusou gravar a foto do profissional. Nada do cadastro é salvo; a mensagem
 * vai para a tela como erro do campo "foto" (ver bootstrap/app.php).
 */
final class FotoNaoGravada extends RuntimeException {}
