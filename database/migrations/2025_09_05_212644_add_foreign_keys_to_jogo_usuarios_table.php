<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jogo_usuarios', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'jogo_usuarios_empresa_id_fkey')->references(['id'])->on('empresas')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['jogo_id'], 'jogo_usuarios_jogo_id_fkey')->references(['id'])->on('jogos')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_id'], 'jogo_usuarios_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jogo_usuarios', function (Blueprint $table) {
            $table->dropForeign('jogo_usuarios_empresa_id_fkey');
            $table->dropForeign('jogo_usuarios_jogo_id_fkey');
            $table->dropForeign('jogo_usuarios_user_id_fkey');
        });
    }
};
