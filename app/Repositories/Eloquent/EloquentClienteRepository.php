<?php

namespace App\Repositories\Eloquent;

use App\Models\Cliente;
use App\Repositories\Interfaces\ClienteRepositoryInterface;

class EloquentClienteRepository implements ClienteRepositoryInterface
{
    protected $model;

    public function __construct(Cliente $cliente)
    {
        $this->model = $cliente;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function create(array $data): Cliente
    {
        return $this->model->create($data);
    }

    public function update(Cliente $cliente, array $data): Cliente
    {
        $cliente->update($data);
        return $cliente;
    }

    public function delete(Cliente $cliente): bool
    {
        if ($cliente->produtosFavoritos()->exists()) {
            throw new \Exception('Não é possível excluir o cliente porque ele possui produtos favoritos cadastrados.', 409);
        }
        return (bool) $cliente->delete();
    }
    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void
    {
        $cliente = $this->model->findOrFail($idCliente);
        $cliente->produtosFavoritos()->detach($idProduto);
    }
}
