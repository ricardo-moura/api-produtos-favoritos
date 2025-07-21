<?php

namespace App\Repositories\Interfaces;

use App\Models\Cliente;
use App\Models\Produto;

interface ClienteRepositoryInterface
{
    public function getAll();

    public function create(array $data): Cliente;

    public function update(Cliente $cliente, array $data): Cliente;

    public function delete(Cliente $cliente): bool;

    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void;

    public function buscarClienteComProdutosFavoritos(int $id): ?Cliente;

    public function verificarProdutoFavorito(int $clienteId, int $produtoId): bool;

    public function adicionarProdutoFavorito(int $clienteId, int $produtoId): void;

    public function buscarProdutoFavorito(int $clienteId, int $produtoId): ?Produto;
}
