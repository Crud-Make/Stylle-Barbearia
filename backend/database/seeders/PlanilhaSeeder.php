<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use UnexpectedValueException;

/**
 * Carga inicial com os dados da planilha que o sistema substitui.
 *
 * O insumo (planilha.json) é gerado por scripts/extrair_planilha.py e já vem na ordem das
 * chaves estrangeiras, com ids determinísticos: rodar de novo num banco limpo dá o mesmo resultado.
 */
class PlanilhaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tabelas = $this->lerTabelas();

        DB::transaction(function () use ($tabelas): void {
            foreach ($tabelas as $tabela => $linhas) {
                DB::table($tabela)->insert($linhas);
            }
        });
    }

    /**
     * Lê o insumo gerado a partir da planilha, conferindo o formato antes de inserir.
     *
     * @return array<string, list<array<mixed>>>
     */
    private function lerTabelas(): array
    {
        $carga = json_decode(File::get(database_path('seeders/planilha.json')), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($carga) || ! is_array($carga['tabelas'] ?? null)) {
            throw new UnexpectedValueException('planilha.json sem a chave "tabelas": rode uv run scripts/extrair_planilha.py.');
        }

        $tabelas = [];

        foreach ($carga['tabelas'] as $tabela => $linhas) {
            if (! is_string($tabela) || ! is_array($linhas)) {
                throw new UnexpectedValueException("planilha.json com a tabela [{$tabela}] fora do formato esperado.");
            }

            $tabelas[$tabela] = array_values(array_filter($linhas, is_array(...)));
        }

        $tabelas['produtos'] = array_map($this->comEstoque(...), $tabelas['produtos'] ?? []);

        return $tabelas;
    }

    /**
     * A planilha não conta estoque: bebida do expositor começa zerada (o ExpositorSeeder faz a
     * carga inicial) e produto de revenda fica sem estoque.
     *
     * @param  array<mixed>  $produto
     * @return array<mixed>
     */
    private function comEstoque(array $produto): array
    {
        return [...$produto, 'estoque' => ($produto['tipo'] ?? null) === 'expositor' ? 0 : null];
    }
}
