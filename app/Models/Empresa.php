<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    public $timestamps = false;

    protected $fillable = ['nome', 'codigo'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function jogos(): BelongsToMany
    {
        return $this->belongsToMany(Jogo::class, 'jogo_empresas');
    }

    public function jogoUsuarios(): HasMany
    {
        return $this->hasMany(JogoUsuario::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'jogo_usuarios', 'empresa_id', 'user_id')
                    ->withPivot('jogo_id', 'created_at');
    }
}
