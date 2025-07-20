<?php

namespace App\Http\Resources\Produtos;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoritoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'imagem' => $this->imagem_url,
            'preco' => $this->preco,
            'descricao' => $this->descricao,
            'categoria' => $this->categoria,
            'image' => $this->image,
            'taxa_avaliacao' => $this->taxa_avaliacao,
            'quantidade_avaliacao' => $this->quantidade_avaliacao,
            'links' => [
                'self' => route('clientes.produtos-favoritos.show', [
                    'cliente' => $request->route('cliente'),
                    'produto' => $this->id
                ]),
                'cliente' => route('clientes.show', [
                    'cliente' => $request->route('cliente')
                ])
            ],
        ];
    }
}
