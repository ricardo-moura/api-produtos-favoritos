<?php

namespace App\Repositories\Interfaces;

use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;

interface ClienteRepositoryInterface
{
    public function getAll();

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator;

    public function create(array $data): Cliente;

    public function update(Cliente $cliente, array $data): Cliente;

    public function delete(Cliente $cliente): bool;

    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void;

    public function buscarClienteComProdutosFavoritos(int $id, int $perPage = 15): Cliente;

    public function paginateProdutosFavoritos(int $clienteId, int $perPage = 15): LengthAwarePaginator;

    public function verificarProdutoFavorito(int $clienteId, int $produtoId): bool;

    public function adicionarProdutoFavorito(int $clienteId, int $produtoId): void;

    public function buscarProdutoFavorito(int $clienteId, int $produtoId): ?Produto;
}
