<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cenario extends Model
{
    use HasFactory;

    protected $table = 'cenarios';

    protected $fillable = ['nome', 'versao', 'descricao'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function insumos(): HasMany
    {
        return $this->hasMany(Insumo::class);
    }

    public function jogos(): HasMany
    {
        return $this->hasMany(Jogo::class);
    }
}
