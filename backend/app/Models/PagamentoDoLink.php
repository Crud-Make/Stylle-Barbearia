<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusPagamento;
use Carbon\CarbonImmutable;
use Database\Factories\PagamentoDoLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pix cobrado pelo link de agendamento: um por horário, com o valor total dos serviços congelado
 * na marcação (docs/features/link-com-pagamento.md).
 *
 * @property string $id
 * @property string $agendamento_id
 * @property string $gateway
 * @property string|null $cobranca_id
 * @property string $valor
 * @property StatusPagamento $status
 * @property string|null $pix_copia_e_cola
 * @property string|null $pix_qr_code
 * @property CarbonImmutable $expira_em
 * @property CarbonImmutable|null $pago_em
 * @property CarbonImmutable|null $criado_em
 * @property-read Agendamento $agendamento
 */
#[Table('pagamentos_do_link')]
#[Fillable(['agendamento_id', 'gateway', 'cobranca_id', 'valor', 'status', 'pix_copia_e_cola', 'pix_qr_code', 'expira_em', 'pago_em'])]
class PagamentoDoLink extends Model
{
    /** @use HasFactory<PagamentoDoLinkFactory> */
    use HasFactory, HasUuids;

    public const CREATED_AT = 'criado_em';

    /** A tabela só registra a criação; a mudança fica em pago_em e no status. */
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'status' => StatusPagamento::class,
            'expira_em' => 'datetime',
            'pago_em' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Agendamento, $this>
     */
    public function agendamento(): BelongsTo
    {
        return $this->belongsTo(Agendamento::class);
    }

    /**
     * Pix já gerado e ainda sem confirmação, dos últimos 7 dias: pendentes e expirados (o cliente
     * pode pagar depois da reserva vencer, e o webhook pode se perder). Os mais novos primeiro, em
     * lotes de 100. Índice pagamentos_do_link_status_expira_idx.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function aConferir(Builder $query): void
    {
        $query->whereIn('status', [StatusPagamento::Pendente, StatusPagamento::Expirado])
            ->where('expira_em', '>', now()->subDays(7))
            ->whereNotNull('cobranca_id')
            ->orderByDesc('expira_em')
            ->limit(100);
    }
}
