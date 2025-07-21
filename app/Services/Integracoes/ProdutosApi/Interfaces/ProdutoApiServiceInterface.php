<?php

namespace App\Services\Integracoes\ProdutosApi\Interfaces;

interface ProdutoApiServiceInterface
{
    public function buscarProduto(int $id): ?array;
}