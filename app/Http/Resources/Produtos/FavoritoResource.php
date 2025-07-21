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
            'produto_externo_id' => $this->produto_externo_id,
            'titulo' => $this->titulo,
            'preco' => $this->preco,
            'descricao' => $this->descricao,
            'categoria' => $this->categoria,
            'imagem' => $this->image,
            'taxa_avaliacao' => $this->taxa_avaliacao,
            'quantidade_avaliacao' => $this->quantidade_avaliacao,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'links' => [
                'self' => route('clientes.produtos-favoritos.show', [
                    'cliente' => $request->route('cliente'),
                    'produto' => $this->id
                ]),
                'cliente' => route('clientes.show', [
                    'cliente' => $request->route('cliente')
                ])
            ]
        ];
    }
}
