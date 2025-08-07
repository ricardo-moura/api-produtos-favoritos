<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produto extends Model
{
    use HasFactory;
    protected $fillable = [
        'produto_externo_id',
        'titulo',
        'preco',
        'descricao',
        'categoria',
        'image',
        'taxa_avaliacao',
        'quantidade_avaliacao',
    ];

    public function clientes()
    {
        return $this->belongsToMany(Cliente::class);
    }
}
