<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\EventoDePagamentoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Aviso recebido do gateway, guardado uma vez por cobrança e evento: o reenvio do mesmo aviso
 * não grava de novo (índice eventos_de_pagamento_unico).
 *
 * @property string $id
 * @property string $gateway
 * @property string $cobranca_id
 * @property string $evento
 * @property array<string, mixed> $payload
 * @property CarbonImmutable|null $recebido_em
 */
#[Table('eventos_de_pagamento')]
#[Fillable(['gateway', 'cobranca_id', 'evento', 'payload'])]
class EventoDePagamento extends Model
{
    /** @use HasFactory<EventoDePagamentoFactory> */
    use HasFactory, HasUuids;

    public const CREATED_AT = 'recebido_em';

    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'json',
        ];
    }
}
