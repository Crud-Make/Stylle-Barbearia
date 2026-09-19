<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->char('aniversario', 5)->nullable()
                ->comment('Dia do aniversário como MM-DD (09-22): ordena e compara sem precisar do ano.');
            $table->smallInteger('ano_nascimento')->nullable()
                ->comment('Ano de nascimento, opcional; só existe junto com o aniversário.');
        });

        DB::statement("alter table clientes add constraint clientes_aniversario_check check (aniversario ~ '^(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$')");
        DB::statement('alter table clientes add constraint clientes_ano_nascimento_check check (ano_nascimento is null or (aniversario is not null and ano_nascimento between 1900 and 2100))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['aniversario', 'ano_nascimento']);
        });
    }
};
