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
        Schema::table('produtos', function (Blueprint $table) {
            $table->integer('estoque')->nullable()->comment('Unidades no expositor. Null nos produtos de revenda.');
            $table->integer('estoque_minimo')->default(3)->comment('No mínimo ou abaixo, a bebida aparece para repor.');
        });

        DB::statement("update produtos set estoque = 0 where tipo = 'expositor'");
        DB::statement('alter table produtos add constraint produtos_estoque_check check (estoque >= 0)');
        DB::statement('alter table produtos add constraint produtos_estoque_minimo_check check (estoque_minimo >= 0)');
        DB::statement("alter table produtos add constraint produtos_estoque_do_expositor_check check ((tipo = 'expositor') = (estoque is not null))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('alter table produtos drop constraint produtos_estoque_do_expositor_check');
        DB::statement('alter table produtos drop constraint produtos_estoque_minimo_check');
        DB::statement('alter table produtos drop constraint produtos_estoque_check');

        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['estoque', 'estoque_minimo']);
        });
    }
};
