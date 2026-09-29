<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Salário fixo por mês (ex.: atendente de meio período), somado ao acerto e tirado do lucro do mês.
     */
    public function up(): void
    {
        Schema::table('profissionais', function (Blueprint $table) {
            $table->decimal('salario_fixo', 10, 2)->nullable()->comment('Salário fixo por mês; null = sem salário fixo.');
        });

        DB::statement('alter table profissionais add constraint profissionais_salario_fixo_check check (salario_fixo > 0)');
    }

    public function down(): void
    {
        Schema::table('profissionais', function (Blueprint $table) {
            $table->dropColumn('salario_fixo');
        });
    }
};
