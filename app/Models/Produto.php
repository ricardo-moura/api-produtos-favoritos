<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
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
