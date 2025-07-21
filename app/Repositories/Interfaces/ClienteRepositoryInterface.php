<?php

namespace App\Repositories\Interfaces;

use App\Models\Cliente;

interface ClienteRepositoryInterface
{
    public function getAll();

    public function create(array $data): Cliente;

    public function update(Cliente $cliente, array $data): Cliente;

    public function delete(Cliente $cliente): bool;

    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void;
}