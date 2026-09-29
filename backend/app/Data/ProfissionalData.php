<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Papel;
use App\Models\Profissional;
use App\Support\Fotos;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Integrante da equipe como as telas de cadastro o mostram, com a regra de comissão quando há e a
 * URL pública da foto (null sem foto: a tela mostra as iniciais) e o e-mail do login (null sem conta).
 * Em listas, carregue regraComissao.faixas e user antes (escopo paraListagem) para não gerar N+1.
 */
#[MapName(SnakeCaseMapper::class)]
final class ProfissionalData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public Papel $papel,
        public ?int $nivel,
        public bool $fazAtendimento,
        public bool $ativo,
        public ?RegraComissaoData $comissao,
        public ?string $fotoUrl,
        public ?string $acesso = null,
        /** Salário fixo por mês em reais ("600.00"); só o dono recebe (semSalario para os outros). */
        public ?string $salarioFixo = null,
    ) {}

    public static function fromModel(Profissional $profissional): self
    {
        $regra = $profissional->loadMissing(['regraComissao.faixas', 'user:id,email'])->regraComissao;

        return new self(
            id: $profissional->id,
            nome: $profissional->nome,
            papel: $profissional->papel,
            nivel: $profissional->nivel,
            fazAtendimento: $profissional->faz_atendimento,
            ativo: $profissional->ativo,
            comissao: $regra === null ? null : RegraComissaoData::fromModel($regra),
            fotoUrl: Fotos::url($profissional->foto_path),
            acesso: $profissional->user?->email,
            salarioFixo: $profissional->salario_fixo,
        );
    }

    /** O mesmo integrante sem o salário, para quem não é o dono. */
    public function semSalario(): self
    {
        $copia = clone $this;
        $copia->salarioFixo = null;

        return $copia;
    }
}
