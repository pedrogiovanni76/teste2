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
        Schema::create('insumos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('cenario_id');
            $table->string('nome');
            $table->string('tipo', 100)->nullable();
            $table->string('unidade_medida', 50)->nullable();
            $table->decimal('custo_unitario', 10)->nullable();
            $table->integer('fornecedor_id')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
