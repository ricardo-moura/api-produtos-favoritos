<?php

namespace App\Repositories\Interfaces;

use App\Models\Produto;

interface ProdutoRepositoryInterface
{
    public function adicionar(array $data): Produto;

    public function buscarPorProdutoExternoId($produtoExternoId): ?Produto;
}