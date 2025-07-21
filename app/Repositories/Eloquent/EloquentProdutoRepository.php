<?php

namespace App\Repositories\Eloquent;

use App\Models\Produto;
use App\Repositories\Interfaces\ProdutoRepositoryInterface;

class EloquentProdutoRepository implements ProdutoRepositoryInterface
{
    public function adicionar(array $data): Produto
    {
        return Produto::firstOrCreate(
            ['produto_externo_id' => $data['id']],
            [
                'titulo'               => $data['title'],
                'preco'                => $data['price'],
                'descricao'            => $data['description'],
                'categoria'            => $data['category'],
                'image'                => $data['image'],
                'taxa_avaliacao'       => $data['rating']['rate'] ?? null,
                'quantidade_avaliacao' => $data['rating']['count'] ?? null,
            ]
        );
    }

    public function buscarPorProdutoExternoId($produtoExternoId): ?Produto
    {
        return Produto::where('produto_externo_id', $produtoExternoId)->first();
    }
}
