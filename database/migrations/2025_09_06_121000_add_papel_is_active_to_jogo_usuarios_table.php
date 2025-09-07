<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('jogo_usuarios', function (Blueprint $table) {
        
            if (!Schema::hasColumn('jogo_usuarios', 'papel')) {
                $table->enum('papel', ['mediador','coordenador','observador','diretor'])->default('diretor')->after('jogo_id');
            }
            if (!Schema::hasColumn('jogo_usuarios', 'ativo')) {
                $table->boolean('ativo')->default(true)->after('papel');
            }
        });

        
        Schema::table('jogo_usuarios', function (Blueprint $table) {
            $table->unique(['jogo_id','empresa_id','user_id'], 'jogo_usuarios_unique_trio');
        });
    }

    public function down(): void
    {
        Schema::table('jogo_usuarios', function (Blueprint $table) {
            $table->dropUnique('jogo_usuarios_unique_trio');
            $table->dropColumn(['papel','is_active']);
        });
    }
};
