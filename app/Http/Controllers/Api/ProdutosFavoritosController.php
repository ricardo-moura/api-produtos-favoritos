<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProdutosFavoritosController extends Controller
{
    public function index()
    {
        $mock = [
            'id' => 1,
            'titulo' => 'Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops',
            'imagem' => 'https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg',
            'preco' => 109.95,
            'taxa_avaliacao' => 3.9,
            'quantidade_avaliacao' => 120,
        ];
        return response()->json($mock);
    }

    public function store(Request $request)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
