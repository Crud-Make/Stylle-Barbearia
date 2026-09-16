<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Cria um profissional mínimo e devolve o id.
 */
function criarProfissional(): string
{
    $id = (string) Str::uuid();
    DB::table('profissionais')->insert(['id' => $id, 'nome' => 'Eduardo', 'papel' => 'barbeiro']);

    return $id;
}

/**
 * Agenda um horário para o profissional.
 */
function agendar(string $profissionalId, string $inicio, string $fim, string $status = 'agendado'): void
{
    DB::table('agendamentos')->insert([
        'profissional_id' => $profissionalId,
        'inicio' => $inicio,
        'fim' => $fim,
        'status' => $status,
    ]);
}

it('rejects an appointment that overlaps another one of the same professional', function () {
    $profissional = criarProfissional();
    agendar($profissional, '2026-09-07 09:00-03:00', '2026-09-07 09:30-03:00');

    expect(fn () => agendar($profissional, '2026-09-07 09:15-03:00', '2026-09-07 09:45-03:00'))
        ->toThrow(QueryException::class, 'agendamentos_sem_conflito');
});

it('frees the slot of a cancelled appointment', function () {
    $profissional = criarProfissional();
    agendar($profissional, '2026-09-07 09:00-03:00', '2026-09-07 09:30-03:00', 'cancelado');

    agendar($profissional, '2026-09-07 09:00-03:00', '2026-09-07 09:30-03:00');

    expect(DB::table('agendamentos')->where('profissional_id', $profissional)->count())->toBe(2);
});

it('rejects a second shop-wide goal for the same period', function () {
    DB::table('metas')->insert(['profissional_id' => null, 'periodo' => 'mensal', 'atendimentos' => 300]);

    expect(fn () => DB::table('metas')->insert(['profissional_id' => null, 'periodo' => 'mensal', 'atendimentos' => 250]))
        ->toThrow(QueryException::class, 'metas_profissional_id_periodo_unique');
});

it('indexes every foreign key with an index led by its columns', function () {
    // Índice parcial não conta: a checagem de FK no delete/update do pai varre a tabela inteira.
    $semIndice = DB::select(<<<'SQL'
        select c.conrelid::regclass::text || '.' || string_agg(a.attname, ',' order by k.ordem) as fk
        from pg_constraint c
        cross join lateral unnest(c.conkey) with ordinality as k(coluna, ordem)
        join pg_attribute a on a.attrelid = c.conrelid and a.attnum = k.coluna
        where c.contype = 'f'
          and c.connamespace = 'public'::regnamespace
          and not exists (
              select 1
              from pg_index i
              where i.indrelid = c.conrelid
                and i.indpred is null
                and (string_to_array(i.indkey::text, ' ')::int2[])[1:cardinality(c.conkey)] @> c.conkey
                and (string_to_array(i.indkey::text, ' ')::int2[])[1:cardinality(c.conkey)] <@ c.conkey
          )
        group by c.oid, c.conrelid
        order by 1
        SQL);

    expect(array_map(fn (object $linha): string => $linha->fk, $semIndice))->toBe([]);
});
