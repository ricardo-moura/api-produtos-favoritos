<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Produtos\FavoritoResource;
use App\Http\Resources\Produtos\FavoritoCollection;
use App\Repositories\Interfaces\ClienteRepositoryInterface;
use App\Repositories\Interfaces\ProdutoRepositoryInterface;
use  App\Services\Integracoes\ProdutosApi\Interfaces\ProdutoApiServiceInterface;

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

    public function index(int $idCliente)
    {
        $cliente = $this->clienteRepository->buscarClienteComProdutosFavoritos($idCliente);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }

        return new FavoritoCollection($cliente->produtosFavoritos);
    }

    public function store(int $idCliente, Request $request)
    {
        $produtoId = $request->produto_id;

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

            return response()->json([
                'data' => $produto,
                'message' => 'Produto adicionado aos favoritos com sucesso!'
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Não foi possível adicionar o produto aos favoritos: ' . $e->getMessage()
            ], 400);
        }
    }

    public function show(int $clienteId, int $produtoId)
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
