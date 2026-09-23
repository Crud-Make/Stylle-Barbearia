<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Models\Cliente;

/**
 * Cliente do lançamento no caixa: o escolhido na busca ou, quando só o nome foi digitado, um
 * cadastro novo com esse nome e o WhatsApp, se veio. Nome igual não reaproveita cadastro: dois
 * "João" são duas pessoas, e quem diz quem é quem é a escolha na busca ou o telefone (22/09/2026).
 * Sem nenhum dos dois, o atendimento fica sem cadastro.
 */
final class GarantirCliente
{
    public function handle(?string $clienteId, ?string $nomeNovo, ?string $telefoneNovo = null): ?string
    {
        if ($clienteId !== null) {
            return $clienteId;
        }

        $nome = trim(preg_replace('/\s+/', ' ', $nomeNovo ?? '') ?? '');

        if ($nome === '') {
            return null;
        }

        // O Form Request já recusa telefone de outro cliente; o createOrFirst cobre o duplo envio.
        return $telefoneNovo === null
            ? Cliente::query()->create(['nome' => $nome])->id
            : Cliente::query()->createOrFirst(['telefone' => $telefoneNovo], ['nome' => $nome])->id;
    }
}
