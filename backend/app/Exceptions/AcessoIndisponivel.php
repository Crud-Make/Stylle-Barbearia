<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * A liberação ou a recusa de acesso não cabe mais: a conta já foi liberada, ou o profissional já
 * tem conta ou foi desativado. A mensagem vai para a tela como erro do campo "profissional_id"
 * (ver bootstrap/app.php).
 */
final class AcessoIndisponivel extends RuntimeException {}
