<?php

namespace App\Repositories\Eloquent;

use Exception;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        return $this->model->select($columns)->paginate($perPage);
    }

    public function create(array $data): Cliente
    {
        return $this->model->create($data);
    }

    public function update(Cliente $cliente, array $data): Cliente
    {
        $cliente->update($data);
        return $cliente->fresh();
    }

    public function delete(Cliente $cliente): bool
    {
        if ($cliente->produtosFavoritos()->exists()) {
            throw new Exception('Não é possível excluir o cliente porque ele possui produtos favoritos cadastrados.', 409);
        }
        return (bool) $cliente->delete();
    }

    public function desfavoritarProdutoParaCliente(int $idCliente, int $idProduto): void
    {
        $cliente = $this->model->findOrFail($idCliente);

        $cliente->produtosFavoritos()->findOrFail($idProduto);

        $cliente->produtosFavoritos()->detach($idProduto);
    }

    public function buscarClienteComProdutosFavoritos(int $id, int $perPage = 15): Cliente
    {
        return $this->model->with('produtosFavoritos')->findOrFail($id);
    }

    public function paginateProdutosFavoritos(int $clienteId, int $perPage = 15): LengthAwarePaginator
    {
        $cliente = $this->model->findOrFail($clienteId);
        return $cliente->produtosFavoritos()->paginate($perPage);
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

    public function buscarProdutoFavorito(int $clienteId, int $produtoId): ?Produto
    {
        return $this->model->findOrFail($clienteId)
            ->produtosFavoritos()
            ->find($produtoId);
    }
}
