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
        Schema::table('simulacoes', function (Blueprint $table) {
            $table->foreign(['executado_por'], 'simulacoes_executado_por_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['jogo_id'], 'simulacoes_jogo_id_fkey')->references(['id'])->on('jogos')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('simulacoes', function (Blueprint $table) {
            $table->dropForeign('simulacoes_executado_por_fkey');
            $table->dropForeign('simulacoes_jogo_id_fkey');
        });
    }
};
