<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\TipoMovimentoExpositor;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

/**
 * Carga inicial do expositor com a contagem informada pelo dono (não é exemplo).
 *
 * - "Água sem gás" da planilha passa a se chamar "Água mineral" (o mesmo produto, sem duplicar);
 * - o "Refrigerante" genérico da planilha é desativado (não apagado: tem vendas);
 * - cada bebida recebe uma entrada "Carga inicial" com chave uuid v5 fixa pelo nome, então rodar
 *   de novo não duplica o movimento nem soma o estoque outra vez.
 */
class ExpositorSeeder extends Seeder
{
    /**
     * Nome → [estoque, preço].
     *
     * @var array<string, array{int, string}>
     */
    public const array CARGA = [
        'Heineken' => [10, '10.00'],
        'Guaraná' => [10, '5.00'],
        'Fanta' => [10, '5.00'],
        'Soda' => [10, '5.00'],
        'Uva' => [1, '5.00'],
        'Água com gás' => [10, '3.00'],
        'Água mineral' => [10, '3.00'],
    ];

    /** Namespace fixo das chaves da carga inicial (uuid v5 do nome). */
    private const string NAMESPACE = '6f1c7a52-2c1e-4f7e-9d0a-8a3e5b1c9d47';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->renomear('Água sem gás', 'Água mineral');
            Produto::query()->where('nome', 'Refrigerante')->where('tipo', TipoProduto::Expositor)->update(['ativo' => false]);

            foreach (self::CARGA as $nome => [$estoque, $preco]) {
                $this->carregar($nome, $estoque, $preco);
            }
        });
    }

    public static function chaveDaCarga(string $nome): string
    {
        return Uuid::uuid5(self::NAMESPACE, "carga-inicial:{$nome}")->toString();
    }

    private function renomear(string $antigo, string $novo): void
    {
        if (Produto::query()->where('nome', $novo)->doesntExist()) {
            Produto::query()->where('nome', $antigo)->update(['nome' => $novo]);
        }
    }

    private function carregar(string $nome, int $estoque, string $preco): void
    {
        $produto = Produto::query()->firstOrCreate(['nome' => $nome], ['tipo' => TipoProduto::Expositor, 'preco' => $preco, 'estoque' => 0]);
        $produto->update(['tipo' => TipoProduto::Expositor, 'preco' => $preco, 'comissao_percentual' => null, 'ativo' => true, 'estoque' => $produto->estoque ?? 0]);
        $chave = self::chaveDaCarga($nome);

        if ($estoque === 0 || MovimentoExpositor::query()->where('chave_idempotencia', $chave)->exists()) {
            return;
        }

        MovimentoExpositor::query()->create([
            'produto_id' => $produto->id,
            'tipo' => TipoMovimentoExpositor::Entrada,
            'quantidade' => $estoque,
            'motivo' => 'Carga inicial',
            'chave_idempotencia' => $chave,
        ]);

        $produto->increment('estoque', $estoque);
    }
}
