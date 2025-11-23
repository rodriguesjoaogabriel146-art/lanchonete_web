<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoItem;

class PedidoController extends Controller
{

    public function index()
    {
        $pedidos = Pedido::with(['itens', 'status'])->get();

        $pedidos->transform(function ($pedido) {
            $pedido->status = $pedido->status ? $pedido->status->ref : null;
            return $pedido;
        });

        return $pedidos;
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente' => 'required|string',
            'telefone' => 'nullable|string',
            'contato' => 'nullable|string',
            'endereco' => 'nullable|string',
            'total' => 'required|numeric',
            'origem' => 'nullable|string',
            'status_id' => 'nullable|integer',
            'instancia' => 'nullable|string',
            'itens' => 'required|array',
        ]);

        $pedido = Pedido::create($data);

        foreach ($data['itens'] as $item) {
            $pedido->itens()->create($item);
        }

        return response()->json([
            'message' => 'Pedido criado com sucesso!',
            'pedido' => $pedido->load('itens'),
        ], 201);
    }

    public function show($id)
    {
        $pedido = Pedido::with('itens')->findOrFail($id);
        return response()->json($pedido);
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $pedido->update($request->only([
            'status_id', 'cliente', 'telefone', 'endereco', 'total'
        ]));

        return response()->json(['message' => 'Pedido atualizado com sucesso']);
    }

    public function destroy($id)
    {
        Pedido::findOrFail($id)->delete();
        return response()->json(['message' => 'Pedido excluído']);
    }
}
