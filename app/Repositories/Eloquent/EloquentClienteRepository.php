<?php

namespace App\Repositories\Eloquent;

use App\Models\Cliente;
use App\Repositories\Contracts\ClienteRepository;

class EloquentClienteRepository implements ClienteRepository
{
    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void
    {
        $cliente = Cliente::findOrFail($idCliente);
        $cliente->produtosFavoritos()->detach($idProduto);
    }
}
