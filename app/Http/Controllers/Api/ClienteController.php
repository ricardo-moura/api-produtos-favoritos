<?php

namespace App\Http\Controllers\Api;

use App\Models\Cliente;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ClienteRepository;
use App\Http\Requests\Cliente\StoreClienteRequest;
use App\Http\Requests\Cliente\UpdateClienteRequest;

class ClienteController extends Controller
{
    protected $repository;

    public function __construct(ClienteRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $clientes = $this->repository->getAll();
        return response()->json($clientes);
    }

    public function store(StoreClienteRequest $request)
    {
        $cliente = $this->repository->create($request->validated());
        return response()->json($cliente, 201);
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente = $this->repository->update($cliente, $request->validated());
        return response()->json($cliente);
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $this->repository->delete($cliente);
            return response()->noContent();
        } catch (\Exception $e) {
            if ($e->getCode() === 409) {
                return response()->json(['message' => $e->getMessage()], 409);
            }
            throw $e;
        }
    }
}
