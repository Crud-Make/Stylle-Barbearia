<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Actions\Cadastros\GarantirCliente;
use App\Actions\Combos\UsarCombo;
use App\Data\Caixa\RegistrarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Lança um atendimento no caixa de hoje com os serviços feitos. O preço de cada serviço fica
 * congelado no lançamento (CongelarPrecosDosServicos). Nome de cliente sem cadastro vira cadastro
 * novo (GarantirCliente). A data é a do caixa; no caixa de um dia passado, sem hora. Com combo
 * (UsarCombo), o serviço do combo e a sobrancelha grátis entram a R$ 0 e o valor cobrado se divide
 * só entre os outros serviços.
 *
 * Idempotente pela chave gerada na tela: a mesma chave devolve o atendimento já lançado.
 */
final class RegistrarAtendimento
{
    public function __construct(
        private readonly CongelarPrecosDosServicos $congelarPrecos,
        private readonly GarantirCliente $garantirCliente,
        private readonly UsarCombo $usarCombo,
    ) {}

    public function handle(RegistrarAtendimentoData $dados): Atendimento
    {
        $existente = Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

        if ($existente !== null) {
            return $existente;
        }

        try {
            return DB::transaction(fn (): Atendimento => $this->lancar($dados));
        } catch (UniqueConstraintViolationException $e) {
            return Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first() ?? throw $e;
        }
    }

    private function lancar(RegistrarAtendimentoData $dados): Atendimento
    {
        $atendimento = Atendimento::query()->create([
            'chave_idempotencia' => $dados->chaveIdempotencia,
            'profissional_id' => $dados->profissionalId,
            'cliente_id' => $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo, $dados->clienteNovoTelefone),
            'data' => $this->dia($dados),
            // Lançado depois, num caixa de dia passado, não se sabe a hora: fica em branco.
            'hora' => $this->dia($dados) === Hoje::data()->toDateString() ? CarbonImmutable::now(Hoje::FUSO)->format('H:i:s') : null,
            'valor' => $dados->valor,
            'forma_pagamento' => $this->forma($dados),
            'caixinha' => $dados->caixinha,
            'observacao' => $dados->observacao,
            'estilo_de_corte_id' => $dados->estiloDeCorteId,
            'infantil' => $dados->infantil,
        ]);

        $gratis = $dados->assinaturaId === null ? [] : $this->usarCombo->handle($atendimento, $dados->assinaturaId, $dados->servicoIds);
        $pagos = array_values(array_diff($dados->servicoIds, $gratis));
        $precos = $pagos === [] ? [] : $this->congelarPrecos->handle($pagos, Dinheiro::centavos($dados->valor));

        foreach ($gratis as $id) {
            $precos[$id] = ['preco' => '0.00'];
        }

        $atendimento->servicos()->attach($precos);

        return $atendimento;
    }

    /**
     * Forma de pagamento gravada: com combo e nada a pagar, nenhuma (é corte do combo); sobrando
     * valor a pagar, a forma é obrigatória.
     */
    private function forma(RegistrarAtendimentoData $dados): ?FormaPagamento
    {
        $aPagar = Dinheiro::centavos($dados->valor) > 0;

        if ($aPagar && $dados->formaPagamento === null) {
            throw ValidationException::withMessages(['forma_pagamento' => 'Escolha como o cliente pagou o restante.']);
        }

        return $aPagar ? $dados->formaPagamento : ($dados->assinaturaId === null ? $dados->formaPagamento : null);
    }

    private function dia(RegistrarAtendimentoData $dados): string
    {
        return $dados->data ?? Hoje::data()->toDateString();
    }
}
