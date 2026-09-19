<?php

declare(strict_types=1);

namespace App\Queries\Agenda;

use App\Data\Agenda\ClienteParaMarcarData;
use App\Models\Cliente;
use App\Support\Aniversario;

/**
 * Clientes para a busca do formulário de marcar horário e para a correção rápida pela agenda, em
 * ordem de nome. Só é carregada quando um dos dois abre (prop opcional do Inertia).
 */
final class ClientesParaMarcarQuery
{
    /**
     * @return array<int, ClienteParaMarcarData>
     */
    public function handle(): array
    {
        return Cliente::query()
            ->orderBy('nome')
            ->get(['id', 'nome', 'telefone', 'aniversario', 'ano_nascimento', 'cidade'])
            ->map(fn (Cliente $cliente): ClienteParaMarcarData => new ClienteParaMarcarData(
                id: $cliente->id,
                nome: $cliente->nome,
                telefone: $cliente->telefone,
                aniversario: Aniversario::paraTela($cliente->aniversario, $cliente->ano_nascimento),
                cidade: $cliente->cidade,
            ))
            ->all();
    }
}
