<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\PedidoDeAcessoData;
use App\Data\Cadastros\PedidosDeAcessoData;
use App\Data\Cadastros\ProfissionalSemContaData;
use App\Models\Profissional;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Contas esperando liberação e os integrantes ativos que ainda não têm login.
 *
 * Índices usados: profissionais (user_id) unique, no whereDoesntHave e no whereNull.
 */
final class PedidosDeAcessoQuery
{
    public function handle(): PedidosDeAcessoData
    {
        $semConta = array_values(Profissional::semConta()->get()
            ->map(fn (Profissional $p): ProfissionalSemContaData => new ProfissionalSemContaData($p->id, $p->nome, $p->papel))
            ->all());

        $pedidos = array_values(User::aguardandoAcesso()->get(['id', 'name', 'email', 'created_at'])
            ->map(fn (User $conta): PedidoDeAcessoData => new PedidoDeAcessoData(
                id: $conta->id,
                nome: $conta->name,
                email: $conta->email,
                criadoEm: $conta->created_at?->toIso8601String() ?? '',
                sugestaoId: self::sugestao($conta->name, $semConta),
            ))
            ->all());

        return new PedidosDeAcessoData(pedidos: $pedidos, semConta: $semConta);
    }

    /**
     * Profissional cujo primeiro nome bate com o primeiro nome do cadastro, sem acento nem caixa:
     * "eduardo silva" sugere "Eduardo".
     *
     * @param  list<ProfissionalSemContaData>  $semConta
     */
    private static function sugestao(string $nome, array $semConta): ?string
    {
        $primeiro = fn (string $texto): string => Str::of($texto)->ascii()->lower()->trim()->before(' ')->value();

        foreach ($semConta as $profissional) {
            if ($primeiro($profissional->nome) === $primeiro($nome)) {
                return $profissional->id;
            }
        }

        return null;
    }
}
