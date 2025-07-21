<?php

namespace App\Http\Controllers\Api;

use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\BasePaginationRequest;
use App\Http\Resources\Produtos\FavoritoResource;
use App\Http\Resources\Produtos\FavoritoCollection;
use App\Repositories\Interfaces\ClienteRepositoryInterface;
use App\Repositories\Interfaces\ProdutoRepositoryInterface;
use App\Http\Requests\ProdutosFavoritos\StoreProdutoFavoritoRequest;
use App\Services\Integracoes\ProdutosApi\Interfaces\ProdutoApiServiceInterface;

class ProdutosFavoritosController extends Controller
{
    protected $produtoApiService;
    protected $produtoRepository;
    protected $clienteRepository;

    public function __construct(
        ProdutoApiServiceInterface $produtoApiService,
        ClienteRepositoryInterface $clienteRepository,
        ProdutoRepositoryInterface $produtoRepository
    ) {
        $this->produtoApiService = $produtoApiService;
        $this->produtoRepository = $produtoRepository;
        $this->clienteRepository = $clienteRepository;
    }


    public function index(int $idCliente, BasePaginationRequest $request)
    {
        try {
            $perPage = $request->validated()['per_page'] ?? 15;
            $produtosFavoritos = $this->clienteRepository->paginateProdutosFavoritos($idCliente, $perPage);
            return new FavoritoCollection($produtosFavoritos);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Erro ao listar produtos favoritos',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(int $idCliente, StoreProdutoFavoritoRequest $request): JsonResponse
    {
        $produtoId = $request->validated()['produto_id'];

        if ($this->clienteRepository->verificarProdutoFavorito($idCliente, $produtoId)) {
            return response()->json([
                'message' => 'Este produto já está na lista de favoritos.'
            ], 409);
        }

        try {
            $produto = $this->produtoRepository->buscarPorProdutoExternoId($produtoId);

            if (!$produto) {
                $dadosProduto = $this->produtoApiService->buscarProduto($produtoId);
                $produto = $this->produtoRepository->adicionar($dadosProduto);
            }

            $this->clienteRepository->adicionarProdutoFavorito($idCliente, $produto->id);

            return (new FavoritoResource($produto))
                ->response()
                ->setStatusCode(201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Não foi possível adicionar o produto aos favoritos: ' . $e->getMessage()
            ], 400);
        }
    }

    public function show(int $clienteId, int $produtoId): FavoritoResource
    {
        $produto = $this->clienteRepository->buscarProdutoFavorito($clienteId, $produtoId);
        return new FavoritoResource($produto);
    }

    public function destroy(int $idCliente, int $idProduto)
    {
        $this->clienteRepository->desfavoritarProdutoParaCliente($idCliente, $idProduto);
        return response()->noContent();
    }
}
