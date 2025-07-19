<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'email'
    ];

    public function produtosFavoritos()
    {
        return $this->belongsToMany(Produto::class);
    }
}
