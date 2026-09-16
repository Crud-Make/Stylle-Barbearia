<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Data\SalvarServicoData;
use App\Models\Servico;

/**
 * Cadastra um serviço no catálogo ou altera um existente. Serviço não é apagado: sai de uso
 * com ativo = false, para não quebrar o histórico de atendimentos.
 */
final class SalvarServico
{
    public function handle(SalvarServicoData $dados, ?Servico $servico = null): Servico
    {
        $servico ??= new Servico;

        $servico->fill([
            'nome' => $dados->nome,
            'categoria' => $dados->categoria,
            'preco' => $dados->preco,
            'duracao_min' => $dados->duracaoMin,
            'ativo' => $dados->ativo,
        ])->save();

        return $servico;
    }
}
