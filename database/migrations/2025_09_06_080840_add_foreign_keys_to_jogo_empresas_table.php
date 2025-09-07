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
        Schema::table('jogo_empresas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'jogo_empresas_empresa_id_fkey')->references(['id'])->on('empresas')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['jogo_id'], 'jogo_empresas_jogo_id_fkey')->references(['id'])->on('jogos')->onUpdate('no action')->onDelete('cascade');
            $table->unique('empresa_id', 'jogo_empresas_empresa_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jogo_empresas', function (Blueprint $table) {
            $table->dropForeign('jogo_empresas_empresa_id_fkey');
            $table->dropForeign('jogo_empresas_jogo_id_fkey');
        });
    }
};
