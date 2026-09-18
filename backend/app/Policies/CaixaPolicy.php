<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Caixa;
use App\Models\User;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * Caixa: a equipe ativa vê; dono e atendente abrem, lançam atendimentos, registram saídas e fecham
 * o caixa de hoje. Caixa de dia passado (dentro do mês corrente) é só do dono: ele abre, lança e
 * fecha o que ficou sem lançar. Caixa fechado não recebe lançamento nem fecha de novo.
 */
final class CaixaPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function abrir(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    /**
     * Abrir (e depois lançar) o caixa de um dia: hoje, quem opera; dia passado do mês corrente,
     * só o dono. Dia futuro ou de outro mês, ninguém.
     */
    public function abrirNoDia(User $user, CarbonImmutable $dia): bool
    {
        $data = $dia->toDateString();
        $hoje = Hoje::data()->toDateString();

        if ($data === $hoje) {
            return $this->abrir($user);
        }

        return $user->papel() === Papel::Dono && $data < $hoje && substr($data, 0, 7) === substr($hoje, 0, 7);
    }

    /** Escolher outro dia no caixa (o seletor de dia): só o dono. */
    public function escolherDia(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function fechar(User $user, Caixa $caixa): bool
    {
        return ! $caixa->estaFechado() && $this->abrirNoDia($user, $caixa->data);
    }

    public function registrarSaida(User $user, Caixa $caixa): bool
    {
        return $this->lancar($user, $caixa);
    }

    public function lancar(User $user, Caixa $caixa): bool
    {
        return ! $caixa->estaFechado() && $this->abrirNoDia($user, $caixa->data);
    }
}
