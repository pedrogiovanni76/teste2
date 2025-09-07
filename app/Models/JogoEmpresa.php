<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JogoEmpresa extends Model
{
    use HasFactory;

    protected $table = 'jogo_empresas';

    public $timestamps = false;

    protected $fillable = [
        'jogo_id',
        'empresa_id',
        'created_at',
    ];

    protected $casts = [
        'jogo_id'    => 'integer',
        'empresa_id' => 'integer',
        'created_at' => 'datetime',
    ];

    public function jogo(): BelongsTo
    {
        return $this->belongsTo(Jogo::class);
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }
}
