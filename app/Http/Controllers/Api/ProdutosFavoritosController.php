<?php

namespace App\Http\Controllers\Api;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Services\StoreApiService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Produtos\FavoritoResource;
use App\Http\Resources\Produtos\FavoritoCollection;
use App\Repositories\Interfaces\ClienteRepositoryInterface;
use App\Repositories\Interfaces\ProdutoRepositoryInterface;

class ProdutosFavoritosController extends Controller
{
    protected $storeApi;
    protected $produtoRepository;
    protected $clienteRepository;


    public function __construct(
        StoreApiService $storeApi,
        ClienteRepositoryInterface $clienteRepository,
        ProdutoRepositoryInterface $produtoRepository
    ) {
        $this->storeApi = $storeApi;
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

        $produto = $this->produtoRepository->buscarPorProdutoExternoId($request->produto_id);

        if ($produto) {
            if ($cliente->produtosFavoritos()->where('produto_externo_id', $request->produto_id)->exists()) {
                return response()->json(['message' => 'Produto já favoritado.'], 409);
            }

            $cliente->produtosFavoritos()->syncWithoutDetaching([$produto->id]);
            return response()->json($produto, 201);
        }

        $data = $this->storeApi->buscarProduto($request->produto_id);

        if (!$data) {
            return response()->json(['error' => 'Produto não encontrado ou API externa indisponível'], 404);
        }

        // 5. Adiciona o produto no banco e vincula ao cliente
        $produto = $this->produtoRepository->adicionar($data);
        $cliente->produtosFavoritos()->syncWithoutDetaching([$produto->id]);

        return response()->json($produto, 201);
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
