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
        Schema::create('simulacoes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('jogo_id');
            $table->integer('periodo_anterior');
            $table->integer('periodo_novo');
            $table->integer('executado_por')->nullable();
            $table->timestamp('data_simulacao')->nullable()->useCurrent();
            $table->jsonb('parametros')->nullable();
            $table->jsonb('resultado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacoes');
    }
};
