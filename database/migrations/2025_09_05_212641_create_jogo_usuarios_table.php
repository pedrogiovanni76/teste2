<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
{
    Schema::create('jogo_usuarios', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('jogo_id');
        $table->unsignedInteger('user_id');
        $table->unsignedInteger('empresa_id')->nullable();  // mediador sem empresa
        $table->string('papel', 20)->default('diretor');
        $table->boolean('ativo')->default(true);
        $table->timestamp('created_at')->useCurrent();

        $table->unique(['jogo_id','user_id'], 'jogo_usuarios_jogo_id_user_id_key');
        $table->index(['jogo_id','papel'], 'ju_idx_jogo_papel');
        $table->index(['jogo_id','empresa_id'], 'ju_idx_jogo_empresa');
    });

    // PERMITIDOS: mediador, coordenador, observador, participante
    DB::statement("
      ALTER TABLE jogo_usuarios
      ADD CONSTRAINT jogo_usuarios_chk_papel_allowed
      CHECK (papel IN ('mediador','coordenador','observador','diretor'))
    ");

    // Coerência com empresa_id
    DB::statement("
      ALTER TABLE jogo_usuarios
      ADD CONSTRAINT jogo_usuarios_chk_papel_empresa
      CHECK (
        (papel = 'mediador' AND empresa_id IS NULL)
        OR (papel <> 'mediador' AND empresa_id IS NOT NULL)
      )
    ");
}

public function down(): void
{
    // Primeiro derrube as constraints (evita erro ao dropar a tabela)
    DB::statement("ALTER TABLE IF EXISTS jogo_usuarios DROP CONSTRAINT IF EXISTS jogo_usuarios_chk_papel_empresa");
    DB::statement("ALTER TABLE IF EXISTS jogo_usuarios DROP CONSTRAINT IF EXISTS jogo_usuarios_chk_papel_allowed");

    Schema::dropIfExists('jogo_usuarios');
}
};