<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class StoreApiService
{
    public function buscarProduto($produtoId)
    {
        try {
            $response = Http::timeout(5)->get("https://fakestoreapi.com/products/{$produtoId}");
        } catch (\Exception $e) {
            return null;
        }

        if (!$response->ok()) {
            return null;
        }

        $data = $response->json();
        if (!$data || !isset($data['id'])) {
            return null;
        }

        return $data;
    }
}