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
        Schema::table('insumos', function (Blueprint $table) {
            $table->foreign(['cenario_id'], 'insumos_cenario_id_fkey')->references(['id'])->on('cenarios')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['fornecedor_id'], 'insumos_fornecedor_id_fkey')->references(['id'])->on('fornecedores')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropForeign('insumos_cenario_id_fkey');
            $table->dropForeign('insumos_fornecedor_id_fkey');
        });
    }
};
