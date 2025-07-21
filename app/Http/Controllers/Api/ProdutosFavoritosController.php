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

    public function index(int $idCliente)
    {
        $cliente = Cliente::findOrFail($idCliente);
        $produtosFavoritos = $cliente->produtosFavoritos()->get();

        return new FavoritoCollection($produtosFavoritos);
    }

    public function store(int $idCliente, Request $request)
    {
        $cliente = Cliente::findOrFail($idCliente);
        $produtoId = $request->produto_id;

        $produto = $this->produtoRepository->buscarPorProdutoExternoId($produtoId);

        if ($produto && $cliente->produtosFavoritos()->where('produto_externo_id', $produtoId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Este produto já está na lista de favoritos.'
            ], 409);
        }

        try {

            if (!$produto) {
                $dadosProduto = $this->produtoApiService->buscarProduto($produtoId);
                $produto = $this->produtoRepository->adicionar($dadosProduto);
            }

            $cliente->produtosFavoritos()->syncWithoutDetaching([$produto->id]);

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

    public function show(int $cliente, int $produto)
    {
        $cliente = Cliente::findOrFail($cliente);
        $produtoFavorito = $cliente->produtosFavoritos()->findOrFail($produto);

        return new FavoritoResource($produtoFavorito);
    }

    public function destroy(int $idCliente, int $idProduto)
    {
        $this->clienteRepository->desfavoritarProdutoParaCliente($idCliente, $idProduto);
        return response()->noContent();
    }
}
