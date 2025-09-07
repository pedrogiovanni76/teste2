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
        Schema::create('jogo_empresas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('jogo_id');
            $table->integer('empresa_id');
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->unique(['jogo_id', 'empresa_id'], 'jogo_empresas_jogo_id_empresa_id_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jogo_empresas');
    }
};
