<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Data\SalvarClienteData;
use App\Models\Cliente;

/**
 * Cadastra um cliente ou altera um existente. Cliente não é excluído.
 */
final class SalvarCliente
{
    public function handle(SalvarClienteData $dados, ?Cliente $cliente = null): Cliente
    {
        $cliente ??= new Cliente;

        $cliente->fill([
            'nome' => $dados->nome,
            'telefone' => $dados->telefone,
            'observacao' => $dados->observacao,
            'aniversario' => $dados->aniversario,
            'ano_nascimento' => $dados->anoNascimento,
            'cidade' => $dados->cidade,
        ])->save();

        return $cliente;
    }
}
