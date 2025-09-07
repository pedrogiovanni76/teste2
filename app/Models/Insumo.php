<?php

// app/Models/Insumo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Insumo extends Model
{
    use HasFactory;

    protected $table = 'insumos';

    public $timestamps = false; // só created_at na tabela

    protected $fillable = [
        'cenario_id',
        'nome',
        'tipo',
        'unidade_medida',
        'custo_unitario',
        'fornecedor_id',
    ];

    protected $casts = [
        'cenario_id'     => 'integer',
        'fornecedor_id'  => 'integer',
        'custo_unitario' => 'decimal:2',
        'created_at'     => 'datetime',
    ];

    public function cenario(): BelongsTo
    {
        return $this->belongsTo(Cenario::class);
    }

    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Fornecedor::class);
    }
}
