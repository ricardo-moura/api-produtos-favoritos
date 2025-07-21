<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\BasePaginationRequest;
use App\Http\Resources\Cliente\ClienteResource;
use App\Http\Resources\Cliente\ClienteCollection;
use App\Http\Requests\Cliente\StoreClienteRequest;
use App\Http\Requests\Cliente\UpdateClienteRequest;
use App\Repositories\Interfaces\ClienteRepositoryInterface;

class ClienteController extends Controller
{
    protected $repository;

    public function __construct(ClienteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(BasePaginationRequest $request): ClienteCollection
    {
        $perPage = $request->validated()['per_page'] ?? 15;
        $clientes = $this->repository->paginate($perPage);
        return new ClienteCollection($clientes);
    }

    public function store(StoreClienteRequest $request): JsonResponse|ClienteResource
    {
        try {
            $cliente = $this->repository->create($request->validated());
            return (new ClienteResource($cliente))
                ->response()
                ->setStatusCode(201);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Erro ao criar cliente',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Cliente $cliente): ClienteResource
    {
        return new ClienteResource($cliente->load('produtosFavoritos'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente): ClienteResource|JsonResponse
    {
        try {
            $cliente = $this->repository->update($cliente, $request->validated());
            return (new ClienteResource($cliente))
                ->response()
                ->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Erro ao atualizar cliente',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $this->repository->delete($cliente);
            return response()->noContent();
        } catch (Exception $e) {
            if ($e->getCode() === 409) {
                return response()->json(['message' => $e->getMessage()], 409);
            }
            return response()->json([
                'error' => 'Erro ao excluir cliente',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
