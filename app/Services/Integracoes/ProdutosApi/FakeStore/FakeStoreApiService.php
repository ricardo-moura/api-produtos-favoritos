<?php

namespace App\Services\Integracoes\ProdutosApi\FakeStore;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use App\Services\Integracoes\ProdutosApi\Interfaces\ProdutoApiServiceInterface;

class FakeStoreApiService implements ProdutoApiServiceInterface
{
    private string $baseUrl;

    private int $timeout;

    public function __construct(string $baseUrl = 'https://fakestoreapi.com', int $timeout = 5)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    public function buscarProduto(int $id): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/products/{$id}");

            if (!$response->successful()) {
                throw new Exception("Falha ao buscar produto. Status: {$response->status()}");
            }

            $data = $response->json();

            if (!$data || !isset($data['id'])) {
                throw new Exception('Resposta inválida da API');
            }

            return $data;
        } catch (RequestException $e) {
            throw new Exception("Erro na requisição: " . $e->getMessage(), 0, $e);
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar produto: " . $e->getMessage(), 0, $e);
        }
    }
}