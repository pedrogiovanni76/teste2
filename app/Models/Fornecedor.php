<?php

// app/Models/Fornecedor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fornecedor extends Model
{
    use HasFactory;
    protected $table = 'fornecedores';
    public $timestamps = false;
    protected $fillable = ['nome'];

    public function insumos(): HasMany
    {
        return $this->hasMany(Insumo::class);
    }
}
