<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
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
        Schema::create('metas', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->nullable()->comment('Null = meta da barbearia.')->constrained('profissionais')->cascadeOnDelete();
            $table->enum('periodo', ['semanal', 'mensal']);
            $table->integer('atendimentos');

            $table->unique(['profissional_id', 'periodo'])->nullsNotDistinct();
            $table->comment('Meta de atendimentos por profissional ou da barbearia inteira.');
        });

        DB::statement('alter table metas add constraint metas_atendimentos_check check (atendimentos > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metas');
    }
};
