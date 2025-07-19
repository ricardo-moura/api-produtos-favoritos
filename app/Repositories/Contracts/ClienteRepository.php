<?php

namespace App\Repositories\Contracts;

use App\Models\Produto;

interface ClienteRepository
{
    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void;
}