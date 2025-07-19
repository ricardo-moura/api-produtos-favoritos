<?php

namespace App\Repositories\Contracts;

use App\Models\Produto;

interface ProdutoRepository
{
    public function adicionar(array $data): Produto;

    public function buscarPorProdutoExternoId($produtoExternoId): ?Produto;
}