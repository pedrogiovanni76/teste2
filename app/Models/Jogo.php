<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Jogo extends Model
{
    use HasFactory;

    protected $table = 'jogos';

    protected $fillable = [
        'nome',
        'status',
        'cenario_id',
    ];

    protected $casts = [
        'cenario_id'    => 'integer',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    protected $attributes = [
        'status'        => 'inativo',
        'periodo_atual' => 1,
    ];

    public const STATUS_ATIVO   = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    public function cenario(): BelongsTo
    {
        return $this->belongsTo(Cenario::class);
    }


    public function simulacoes(): HasMany
    {
        return $this->hasMany(Simulacao::class);
    }

    public function empresas(): BelongsToMany
    {
        // Tabela pivô: jogo_empresas (campos: jogo_id, empresa_id, created_at)
        return $this->belongsToMany(Empresa::class, 'jogo_empresas', 'jogo_id', 'empresa_id')
                    ->withPivot('created_at');
    }

    public function usuarios(): BelongsToMany
    {
        // Tabela pivô: jogo_usuarios (jogo_id, user_id, empresa_id, created_at)
        return $this->belongsToMany(User::class, 'jogo_usuarios', 'jogo_id', 'user_id')
                    ->withPivot('empresa_id', 'created_at');
    }
    // Scopes úteis
    public function scopeAtivos($query)
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    public function scopeInativos($query)
    {
        return $query->where('status', self::STATUS_INATIVO);
    }


    protected static function booted(): void
    {
        static::creating(function (Jogo $jogo) {
            // define período inicial
            $jogo->periodo_atual = $jogo->periodo_atual ?: 1;

            // gera código
            if (blank($jogo->codigo)) {
                $jogo->codigo = static::generateCodigo();
            }
        });
    }

    public static function generateCodigo(): string
    {
        // Cria um código único no formato JG-XXXXXX
        do {
            $code = 'JG-'.Str::upper(Str::random(6));
        } while (static::where('codigo', $code)->exists());

        return $code;
    }
}
