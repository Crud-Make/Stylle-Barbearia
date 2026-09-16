<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assinatura_usos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('assinatura_id')->constrained('assinaturas')->cascadeOnDelete();
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->foreignUuid('atendimento_id')->nullable()->unique()->constrained('atendimentos')->nullOnDelete();

            $table->index('assinatura_id', 'assinatura_usos_assinatura_idx');
            $table->comment('Cada corte usado de uma assinatura.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assinatura_usos');
    }
};
