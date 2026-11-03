<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nome de usuário para entrar sem digitar e-mail. Opcional: quem já tem conta segue entrando
     * com o e-mail até escolher um usuário no perfil.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('usuario', 30)->nullable()->unique()->after('name')
                ->comment('Minúsculo, letras/números/ponto/sublinhado; entra no lugar do e-mail.');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('usuario');
        });
    }
};
