<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * A liberação ou a recusa de acesso não cabe: a conta já foi liberada ou já tem movimentos, ou o
 * profissional já tem conta ou foi desativado. A mensagem vai para a tela como erro "acesso"
 * (ver bootstrap/app.php).
 */
final class AcessoIndisponivel extends RuntimeException {}
