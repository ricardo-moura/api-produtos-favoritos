<?php

namespace App\Repositories\Eloquent;

use App\Models\Cliente;
use App\Models\Produto;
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

        $cliente->produtosFavoritos()->findOrFail($idProduto);

        $cliente->produtosFavoritos()->detach($idProduto);
    }

    public function buscarClienteComProdutosFavoritos(int $id): Cliente
    {
        return $this->model->with('produtosFavoritos')->findOrFail($id);
    }

    public function verificarProdutoFavorito(int $clienteId, int $produtoId): bool
    {
        return $this->model->findOrFail($clienteId)
            ->produtosFavoritos()
            ->where('produtos.id', $produtoId)
            ->exists();
    }

    public function adicionarProdutoFavorito(int $clienteId, int $produtoId): void
    {
        $cliente = $this->model->findOrFail($clienteId);
        $cliente->produtosFavoritos()->syncWithoutDetaching([$produtoId]);
    }

    public function buscarProdutoFavorito(int $clienteId, int $produtoId): Produto
    {
        $cliente = $this->model->findOrFail($clienteId);
        return $cliente->produtosFavoritos()->findOrFail($produtoId);
    }
}
