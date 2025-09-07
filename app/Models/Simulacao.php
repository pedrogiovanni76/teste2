<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Simulacao extends Model
{
    use HasFactory;

    protected $table = 'simulacoes';

    public $timestamps = false;

    protected $fillable = [
        'jogo_id',
        'periodo_anterior',
        'periodo_novo',
        'executado_por',
        'data_simulacao',
        'parametros',
        'resultado',
    ];

    protected $casts = [
        'jogo_id'          => 'integer',
        'periodo_anterior' => 'integer',
        'periodo_novo'     => 'integer',
        'executado_por'    => 'integer',
        'data_simulacao'   => 'datetime',
        'parametros'       => 'array', // JSONB
        'resultado'        => 'array', // JSONB
    ];

    public function jogo(): BelongsTo
    {
        return $this->belongsTo(Jogo::class);
    }

    public function executadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executado_por');
    }
}
