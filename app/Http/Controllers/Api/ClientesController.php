<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index()
    {
        return response()->json(Cliente::all());
    }

    public function store(Request $request)
    {
        $cliente = Cliente::create($request->all());

        return response()->json($cliente, 201);
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function update(Cliente $cliente, Request $request)
    {
        $cliente->update($request->all());

        return response()->json($cliente);
    }

    public function destroy(int $id)
    {
        $cliente = Cliente::findOrFail($id);

        if ($cliente->produtosFavoritos()->exists()) {
            return response()->json([
                'message' => 'Não é possível excluir o cliente porque ele possui produtos favoritos cadastrados.'
            ], 409);
        }

        $cliente->delete();

        return response()->noContent();
    }
}
