<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;
use Illuminate\Database\Eloquent\Relations\MorphOneOrMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Migrations × Models
|--------------------------------------------------------------------------
|
| As migrations são a fonte da verdade do schema. Estes testes rodam no Postgres de teste e
| falham quando um Model declara o que o banco não tem (tabela, coluna, chave estrangeira) ou
| deixa de declarar o que o banco tem (cast de tipo, coluna gravável). Cada Model novo em
| app/Models entra sozinho nos datasets.
|
*/

/**
 * Todos os Models concretos de app/Models, indexados pelo nome curto.
 *
 * @return array<string, array{class-string<Model>}>
 */
function modelosDaAplicacao(): array
{
    $modelos = [];

    foreach (glob(dirname(__DIR__, 3).'/app/Models/*.php') ?: [] as $arquivo) {
        $classe = 'App\\Models\\'.basename($arquivo, '.php');

        if (is_subclass_of($classe, Model::class) && ! (new ReflectionClass($classe))->isAbstract()) {
            $modelos[class_basename($classe)] = [$classe];
        }
    }

    return $modelos;
}

/**
 * Models do domínio: todos menos o User, que vem do starter kit e segue as regras do Fortify.
 *
 * @return array<string, array{class-string<Model>}>
 */
function modelosDeDominio(): array
{
    return array_filter(modelosDaAplicacao(), fn (array $modelo): bool => $modelo[0] !== User::class);
}

/**
 * Cada estado nomeado das factories de domínio, além do estado padrão.
 *
 * @return array<string, array{class-string<Model>, string|null}>
 */
function estadosDasFactories(): array
{
    $estados = [];

    foreach (modelosDeDominio() as $nome => [$classe]) {
        $estados["{$nome} padrão"] = [$classe, null];
        $factory = 'Database\\Factories\\'.$nome.'Factory';

        foreach ((new ReflectionClass($factory))->getMethods(ReflectionMethod::IS_PUBLIC) as $metodo) {
            if ($metodo->class === $factory && $metodo->name !== 'definition') {
                $estados["{$nome} {$metodo->name}"] = [$classe, $metodo->name];
            }
        }
    }

    return $estados;
}

/**
 * Relações declaradas no próprio Model (inclusive por trait), sem as polimórficas: estas
 * guardam o tipo numa coluna e não têm chave estrangeira no banco para conferir.
 *
 * @return array<string, Relation<Model, Model, mixed>>
 */
function relacoesDoModel(Model $model): array
{
    $relacoes = [];

    foreach ((new ReflectionClass($model))->getMethods(ReflectionMethod::IS_PUBLIC) as $metodo) {
        $retorno = $metodo->getReturnType();

        if ($metodo->class !== $model::class || $metodo->isStatic() || $metodo->getNumberOfRequiredParameters() > 0
            || ! $retorno instanceof ReflectionNamedType || ! is_subclass_of($retorno->getName(), Relation::class)
            || is_a($retorno->getName(), MorphOneOrMany::class, true)
            || is_a($retorno->getName(), MorphTo::class, true)
            || is_a($retorno->getName(), MorphToMany::class, true)) {
            continue;
        }

        $relacoes[$metodo->name] = $model->{$metodo->name}();
    }

    return $relacoes;
}

/**
 * Chaves estrangeiras que uma relação exige, no formato de Schema::getForeignKeys().
 *
 * @return list<array{table: string, columns: list<string>, foreign_table: string, foreign_columns: list<string>}>
 */
function chavesExigidasPela(Relation $relacao): array
{
    return match (true) {
        $relacao instanceof BelongsTo => [[
            'table' => $relacao->getParent()->getTable(),
            'columns' => [$relacao->getForeignKeyName()],
            'foreign_table' => $relacao->getRelated()->getTable(),
            'foreign_columns' => [$relacao->getOwnerKeyName()],
        ]],
        $relacao instanceof HasOneOrMany => [[
            'table' => $relacao->getRelated()->getTable(),
            'columns' => [$relacao->getForeignKeyName()],
            'foreign_table' => $relacao->getParent()->getTable(),
            'foreign_columns' => [$relacao->getLocalKeyName()],
        ]],
        $relacao instanceof BelongsToMany => [[
            'table' => $relacao->getTable(),
            'columns' => [$relacao->getForeignPivotKeyName()],
            'foreign_table' => $relacao->getParent()->getTable(),
            'foreign_columns' => [$relacao->getParentKeyName()],
        ], [
            'table' => $relacao->getTable(),
            'columns' => [$relacao->getRelatedPivotKeyName()],
            'foreign_table' => $relacao->getRelated()->getTable(),
            'foreign_columns' => [$relacao->getRelatedKeyName()],
        ]],
        default => throw new LogicException('Relação sem conferência de chave estrangeira: '.$relacao::class),
    };
}

/**
 * Valores aceitos por cada coluna "enum" da tabela, lidos das constraints check que o
 * Blueprint cria no Postgres.
 *
 * @return array<string, list<string>>
 */
function valoresDeEnumDaTabela(string $tabela): array
{
    $definicoes = DB::table('pg_constraint')
        ->join('pg_class', 'pg_class.oid', '=', 'pg_constraint.conrelid')
        ->where('pg_class.relname', $tabela)
        ->where('pg_constraint.contype', 'c')
        ->selectRaw('pg_get_constraintdef(pg_constraint.oid) as definicao')
        ->pluck('definicao');

    $valores = [];

    foreach ($definicoes as $definicao) {
        if (preg_match('/^CHECK \(\(\((\w+)\)::text = ANY \(\(ARRAY\[(.+)\]\)::text\[\]\)\)\)$/', (string) $definicao, $partes) === 1) {
            preg_match_all("/'([^']*)'::character varying/", $partes[2], $opcoes);
            $valores[$partes[1]] = $opcoes[1];
        }
    }

    return $valores;
}

/**
 * Cast que o Model deve declarar para a coluna, ou null quando o driver já entrega o tipo certo.
 *
 * @param  array{name: string, type_name: string, type: string}  $coluna
 */
function castEsperadoPara(array $coluna): ?string
{
    return match ($coluna['type_name']) {
        'bool' => 'boolean',
        'date' => 'date',
        'timestamp', 'timestamptz' => 'datetime',
        'json', 'jsonb' => 'json',
        'numeric' => 'decimal:'.preg_replace('/^numeric\(\d+,(\d+)\)$/', '$1', $coluna['type']),
        default => null,
    };
}

it('maps the model to an existing table with every declared column', function (string $classe) {
    $model = new $classe;
    $colunas = Schema::getColumnListing($model->getTable());
    $declaradas = [$model->getKeyName(), ...$model->getFillable(), ...array_keys($model->getCasts())];

    if ($model->usesTimestamps()) {
        $declaradas = [...$declaradas, ...array_filter([$model->getCreatedAtColumn(), $model->getUpdatedAtColumn()])];
    }

    expect($colunas)->not->toBeEmpty("A tabela {$model->getTable()} não existe.")
        ->and(array_values(array_diff($declaradas, $colunas)))->toBe([]);
})->with(modelosDaAplicacao());

it('backs every relationship with a foreign key in the database', function (string $classe) {
    $semChave = [];

    foreach (relacoesDoModel(new $classe) as $nome => $relacao) {
        foreach (chavesExigidasPela($relacao) as $chave) {
            $existentes = collect(Schema::getForeignKeys($chave['table']))->map(fn (array $fk): array => [
                'table' => $chave['table'],
                'columns' => $fk['columns'],
                'foreign_table' => $fk['foreign_table'],
                'foreign_columns' => $fk['foreign_columns'],
            ]);

            if (! $existentes->contains($chave)) {
                $semChave[] = "{$nome}(): {$chave['table']}.".implode(',', $chave['columns'])." -> {$chave['foreign_table']}";
            }
        }
    }

    expect($semChave)->toBe([]);
})->with(modelosDaAplicacao());

it('casts every column whose database type the driver does not deliver as is', function (string $classe) {
    $model = new $classe;
    $enums = valoresDeEnumDaTabela($model->getTable());
    $casts = $model->getCasts();

    foreach (Schema::getColumns($model->getTable()) as $coluna) {
        $nome = $coluna['name'];

        if (in_array($nome, [$model->getKeyName(), ...$model->getDates()], true)) {
            continue;
        }

        if (isset($enums[$nome])) {
            expect($casts[$nome] ?? null)->toBeString("{$nome} sem cast para enum.")
                ->and(enum_exists($casts[$nome]))->toBeTrue("{$nome} deveria usar um enum.")
                ->and(array_column($casts[$nome]::cases(), 'value'))->toEqualCanonicalizing($enums[$nome]);

            continue;
        }

        expect($casts[$nome] ?? null)->toBe(castEsperadoPara($coluna), "Cast de {$classe}::\${$nome}.");
    }
})->with(modelosDeDominio());

it('makes every business column mass assignable', function (string $classe) {
    $model = new $classe;
    $geradas = [...$model->getDates(), ...($model->getIncrementing() || $model->usesUniqueIds() ? [$model->getKeyName()] : [])];
    $negocio = array_diff(Schema::getColumnListing($model->getTable()), $geradas);

    expect($model->getFillable())->toEqualCanonicalizing(array_values($negocio));
})->with(modelosDeDominio());

it('persists what the factory state builds', function (string $classe, ?string $estado) {
    /** @var Factory<Model> $factory */
    $factory = $classe::factory();
    $model = ($estado === null ? $factory : $factory->{$estado}())->create();

    expect($model->fresh())->not->toBeNull();
})->with(estadosDasFactories());
